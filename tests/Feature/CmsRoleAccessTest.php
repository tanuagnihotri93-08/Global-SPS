<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CmsRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_guest_cannot_access_admin_dashboard_and_sign_in_remains_visible(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('home'))->assertOk()->assertSee('Sign in');
        $this->get(route('admin.login'))->assertOk();
    }

    public function test_admin_and_editor_can_open_cms_dashboard_but_user_cannot(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');
        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();

        $editor = User::factory()->create();
        $editor->assignRole('editor');
        $this->actingAs($editor)->get(route('admin.dashboard'))->assertOk();

        $user = User::factory()->create();
        $user->assignRole('user');
        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_editor_login_redirects_to_cms_dashboard(): void
    {
        $editor = User::factory()->create([
            'password' => 'password',
        ]);
        $editor->assignRole('editor');

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class)
            ->post(route('login'), [
            'email' => $editor->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_login_redirects_to_admin_dashboard(): void
    {
        $admin = User::factory()->create([
            'password' => 'password',
        ]);
        $admin->assignRole('admin');

        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class)
            ->post(route('login'), [
            'email' => $admin->email,
            'password' => 'password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))->assertOk();
    }
}
