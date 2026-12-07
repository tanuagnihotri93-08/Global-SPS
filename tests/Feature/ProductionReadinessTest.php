<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DevelopmentAdminSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductionReadinessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        Storage::fake('public');
    }

    public function test_database_seeder_does_not_create_test_account_in_production_environment(): void
    {
        $this->app['env'] = 'production';
        $this->artisan('db:seed', ['--class' => \Database\Seeders\DatabaseSeeder::class, '--force' => true])
            ->assertExitCode(0);

        $this->assertDatabaseMissing('users', ['email' => 'test@example.com']);
    }

    public function test_database_seeder_creates_test_account_only_in_testing_environment(): void
    {
        $this->app['env'] = 'testing';
        $this->artisan('db:seed', ['--class' => \Database\Seeders\DatabaseSeeder::class])
            ->assertExitCode(0);

        $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
    }

    public function test_role_and_development_admin_permission_sets_are_consistent(): void
    {
        $this->seed(RolePermissionSeeder::class);

        config(['permission.cache.store' => 'array']);
        putenv('DEV_ADMIN_PASSWORD=Strong-Development-Password-123');

        $this->artisan('db:seed', ['--class' => DevelopmentAdminSeeder::class])
            ->assertExitCode(0);

        $admin = User::where('email', 'tanu@gmail.com')->firstOrFail();
        $this->assertTrue($admin->hasRole('admin'));
        $this->assertTrue($admin->hasPermissionTo('manage categories'));
        $this->assertTrue($admin->hasPermissionTo('manage settings'));
    }

    public function test_contact_honeypot_rejects_filled_hidden_field(): void
    {
        $this->post(route('contact.submit'), [
            'name' => 'Asha Mehta',
            'company' => 'Grid Works',
            'phone' => '9876543210',
            'email' => 'asha@example.com',
            'message' => 'Please share the catalog.',
            'website' => 'https://spam.example',
        ])->assertSessionHasErrors('website');
    }

    public function test_public_inquiry_endpoint_is_throttled(): void
    {
        for ($attempt = 1; $attempt <= 11; $attempt++) {
            $response = $this->post(route('corelink.inquiry'), [
                'name' => 'Visitor '.$attempt,
                'email' => 'visitor'.$attempt.'@example.com',
                'message' => 'CoreLINK demo request.',
                'website' => '',
            ]);
        }

        $response->assertStatus(429);
    }

    public function test_dynamic_public_settings_are_rendered_with_fallbacks(): void
    {
        Setting::put('company_name', 'Global SPS Test');
        Setting::put('contact_email', 'test-contact@example.com');
        Setting::put('phone', '+91 99999 99999');
        Setting::put('address', 'Test Address');
        Setting::put('meta_title', 'Test Meta Title');
        Setting::put('meta_description', 'Test meta description');

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('Global SPS Test')
            ->assertSee('test-contact@example.com')
            ->assertSee('Test Address')
            ->assertSee('Test meta description');
    }
}
