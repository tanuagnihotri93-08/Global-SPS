<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Enquiry;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminWorkspaceModulesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_admin_can_manage_categories_and_editing_a_category_keeps_products_assigned(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Transformer Cores', 'description' => 'Core processing equipment', 'is_active' => '1',
        ])->assertRedirect(route('admin.categories.index'));

        $category = Category::query()->where('name', 'Transformer Cores')->firstOrFail();
        $this->assertSame('transformer-cores', $category->slug);
        Product::create([
            'category' => 'Transformer Cores', 'name' => 'Core Line', 'slug' => 'core-line',
            'short_description' => 'Transformer core production line.', 'status' => 'draft',
        ]);

        $this->actingAs($admin)->put(route('admin.categories.update', $category), [
            'name' => 'Transformer Core Machines', 'description' => 'Updated', 'is_active' => '0',
        ])->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', ['slug' => 'transformer-core-machines', 'is_active' => 0]);
        $this->assertDatabaseHas('products', ['slug' => 'core-line', 'category' => 'Transformer Core Machines']);
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $category->fresh()))
            ->assertSessionHasErrors('category');
    }

    public function test_contact_corelink_and_accessory_submissions_are_saved_as_enquiries(): void
    {
        $this->post(route('contact.submit'), [
            'name' => 'Asha Mehta', 'company' => 'Grid Works', 'phone' => '9876543210',
            'email' => 'asha@example.com', 'message' => 'Please share the catalog.', 'website' => '',
        ])->assertSessionHas('form_status');

        $this->post(route('corelink.inquiry'), [
            'name' => 'Dev Singh', 'email' => 'dev@example.com', 'message' => 'CoreLINK demo request.', 'website' => '',
        ])->assertSessionHas('form_status');

        $this->post(route('spares.inquiry'), [
            'material' => 'CRGO', 'machine_type' => 'Mitre Core', 'monthly_target_tons' => 20,
            'machine_timeline' => '3 Months', 'first_name' => 'Riya', 'last_name' => 'Kapoor',
            'company_name' => 'Power Systems', 'company_address' => 'Mohali',
            'email' => 'riya@example.com', 'phone' => '9999999999', 'inquiry_details' => 'Need a new line.', 'website' => '',
        ])->assertSessionHas('form_status');

        $this->assertDatabaseCount('enquiries', 3);
        $this->assertDatabaseHas('enquiries', ['name' => 'Riya Kapoor', 'inquiry_type' => 'Accessories']);
        $this->assertSame('CRGO', Enquiry::query()->where('email', 'riya@example.com')->firstOrFail()->details['material']);
    }

    public function test_admin_can_update_enquiry_status_and_save_settings(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $enquiry = Enquiry::create([
            'name' => 'Nikhil Sharma', 'email' => 'nikhil@example.com', 'inquiry_type' => 'Contact',
            'message' => 'Need support.', 'status' => 'new',
        ]);

        $this->actingAs($admin)->patch(route('admin.enquiries.status', $enquiry), ['status' => 'in_progress'])
            ->assertRedirect();
        $this->assertDatabaseHas('enquiries', ['id' => $enquiry->id, 'status' => 'in_progress']);

        $this->actingAs($admin)->put(route('admin.settings.update'), [
            'company_name' => 'Global SPS India', 'contact_email' => 'contact@example.com',
            'phone' => '+91 90410 21442', 'address' => 'Mohali, Punjab',
            'meta_title' => 'Global SPS', 'meta_description' => 'Industrial automation solutions.',
            'facebook_url' => '', 'linkedin_url' => '', 'youtube_url' => '',
        ])->assertRedirect();
        $this->assertSame('Global SPS India', Setting::valueFor('company_name'));
    }

    public function test_only_admin_can_open_user_and_settings_modules_and_last_admin_is_protected(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $editor = User::factory()->create();
        $editor->assignRole('editor');

        $this->actingAs($editor)->get(route('admin.users.index'))->assertForbidden();
        $this->actingAs($editor)->get(route('admin.settings.edit'))->assertForbidden();

        $this->actingAs($admin)->put(route('admin.users.update', $admin), [
            'name' => $admin->name, 'email' => $admin->email, 'role' => 'user', 'is_active' => '1',
        ])->assertSessionHasErrors('account');
    }

    public function test_admin_module_pages_render_and_inactive_accounts_cannot_sign_in(): void
    {
        $admin = User::factory()->create(['password' => 'password']);
        $admin->assignRole('admin');

        $this->actingAs($admin)
            ->get(route('admin.categories.index'))->assertOk()
            ->assertSee('Categories');
        $this->get(route('admin.dashboard'))->assertOk()
            ->assertSee('bootstrap-icons.min.css')
            ->assertSee('bi-speedometer2');
        $category = Category::create(['name' => 'General', 'slug' => 'general', 'is_active' => true]);
        $this->get(route('admin.categories.create'))->assertOk();
        $this->get(route('admin.categories.edit', $category))->assertOk();
        $this->get(route('admin.enquiries.index'))
            ->assertOk()
            ->assertSee('Enquiry inbox')
            ->assertSee('Actions');
        $enquiry = Enquiry::create(['name' => 'Visitor', 'email' => 'visitor@example.com', 'inquiry_type' => 'Contact', 'status' => 'new']);
        $this->get(route('admin.enquiries.show', $enquiry))->assertOk()->assertSee('CONTACT INFORMATION');
        $this->get(route('admin.users.index'))->assertOk()->assertSee('User management');
        $this->get(route('admin.users.show', $admin))->assertOk();
        $this->get(route('admin.users.edit', $admin))->assertOk();
        $this->get(route('admin.settings.edit'))->assertOk()->assertSee('Application settings');

        auth()->logout();
        $inactive = User::factory()->create(['password' => 'password', 'is_active' => false]);
        $inactive->assignRole('user');
        $this->post(route('login'), ['email' => $inactive->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $this->actingAs($inactive)->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_cms_datatables_apply_validated_server_sorting_and_page_sizes(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        foreach (range(1, 12) as $index) {
            Category::create([
                'name' => sprintf('Table Category %02d', $index),
                'slug' => 'table-category-'.$index,
                'is_active' => true,
            ]);
            Enquiry::create([
                'name' => sprintf('Table Contact %02d', $index),
                'email' => sprintf('table-contact-%02d@example.com', $index),
                'inquiry_type' => 'Contact',
                'message' => 'Server-side table test.',
                'status' => 'new',
            ]);
            User::factory()->create([
                'name' => sprintf('Table User %02d', $index),
                'email' => sprintf('table-user-%02d@example.com', $index),
            ]);
        }

        $this->actingAs($admin);

        $categories = $this->get(route('admin.categories.index', [
            'sort' => 'name', 'direction' => 'desc', 'per_page' => 10,
        ]))->assertOk()->viewData('categories');
        $this->assertSame(10, $categories->perPage());
        $this->assertSame('Table Category 12', $categories->first()->name);
        $this->assertSame(12, $categories->total());

        $enquiries = $this->get(route('admin.enquiries.index', [
            'sort' => 'name', 'direction' => 'asc', 'per_page' => 25,
        ]))->assertOk()->viewData('enquiries');
        $this->assertSame(25, $enquiries->perPage());
        $this->assertSame('Table Contact 01', $enquiries->first()->name);
        $this->assertSame(12, $enquiries->total());

        $users = $this->get(route('admin.users.index', [
            'sort' => 'name', 'direction' => 'asc', 'per_page' => 10,
        ]))->assertOk()->viewData('users');
        $this->assertSame(10, $users->perPage());
        $userNames = $users->getCollection()->pluck('name')->all();
        $this->assertSame($userNames, collect($userNames)->sort()->values()->all());
        $this->assertContains('Table User 01', $userNames);
        $this->assertSame(13, $users->total());
    }
}
