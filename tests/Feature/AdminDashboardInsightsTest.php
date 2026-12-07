<?php

namespace Tests\Feature;

use App\Models\Enquiry;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminDashboardInsightsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
        Storage::fake('public');
    }

    public function test_admin_dashboard_shows_real_activity_system_health_and_product_thumbnails(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $createdProduct = Product::create([
            'category' => 'Core Cutting Machines',
            'name' => 'New Dashboard Product',
            'slug' => 'new-dashboard-product',
            'short_description' => 'Created for dashboard activity.',
            'status' => 'published',
        ]);
        $imagePath = UploadedFile::fake()->image('dashboard-product.png')->store('products', 'public');
        $createdProduct->update(['image_path' => $imagePath]);
        $createdAt = now()->subMinutes(20);
        DB::table('products')->where('id', $createdProduct->id)->update([
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        $updatedProduct = Product::create([
            'category' => 'Core Cutting Machines',
            'name' => 'Updated Dashboard Product',
            'slug' => 'updated-dashboard-product',
            'short_description' => 'Updated for dashboard activity.',
            'status' => 'draft',
        ]);
        DB::table('products')->where('id', $updatedProduct->id)->update([
            'created_at' => now()->subDay(),
            'updated_at' => now()->subHour(),
        ]);

        $enquiry = Enquiry::create([
            'name' => 'Private Customer Name',
            'email' => 'customer@example.com',
            'inquiry_type' => 'CoreLINK',
            'message' => 'A real customer enquiry.',
            'status' => 'new',
        ]);
        DB::table('enquiries')->where('id', $enquiry->id)->update(['created_at' => now()]);

        $response = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()
            ->assertSee('Systems operational')
            ->assertSee('Recent admin activity')
            ->assertSee('System overview')
            ->assertSee('Product created')
            ->assertSee('Product updated')
            ->assertSee('Enquiry received')
            ->assertSee('CoreLINK')
            ->assertSee($imagePath)
            ->assertDontSee('Private Customer Name');

        $activity = $response->viewData('recentActivity');
        $this->assertSame(
            ['Enquiry received', 'Product created', 'Product updated'],
            $activity->pluck('label')->all(),
        );
        $this->assertSame(
            ['Operational', 'Connected', 'Writable'],
            collect($response->viewData('systemOverview'))->pluck('status')->all(),
        );
    }

    public function test_editor_dashboard_does_not_expose_enquiry_activity_they_cannot_manage(): void
    {
        $editor = User::factory()->create();
        $editor->assignRole('editor');
        Enquiry::create([
            'name' => 'Private Customer Name',
            'email' => 'customer@example.com',
            'inquiry_type' => 'Contact',
            'message' => 'A private enquiry.',
            'status' => 'new',
        ]);

        $response = $this->actingAs($editor)->get(route('admin.dashboard'))->assertOk()
            ->assertDontSee('Enquiry received')
            ->assertDontSee('Private Customer Name');

        $this->assertSame(0, $response->viewData('recentActivity')->count());
    }
}
