<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class);
        $this->seed(RolePermissionSeeder::class);
    }

    public function test_admin_can_view_profile_update_details_and_change_password(): void
    {
        $admin = User::factory()->create(['name' => 'Tanu Admin', 'email' => 'tanu@example.com', 'password' => 'old-password']);
        $admin->assignRole('admin');

        $this->actingAs($admin)->get(route('admin.profile'))
            ->assertOk()->assertSee('Tanu Admin')->assertSee('Change password');

        $this->actingAs($admin)->patch(route('admin.profile.update'), [
            'name' => 'Tanu Sharma', 'email' => 'tanu.sharma@example.com',
        ])->assertRedirect()->assertSessionHas('status');
        $this->assertDatabaseHas('users', ['id' => $admin->id, 'name' => 'Tanu Sharma', 'email' => 'tanu.sharma@example.com']);

        $this->actingAs($admin)->put(route('admin.profile.password'), [
            'current_password' => 'old-password',
            'password' => 'new-secure-password-123',
            'password_confirmation' => 'new-secure-password-123',
        ])->assertRedirect()->assertSessionHas('status');

        $this->assertTrue(Hash::check('new-secure-password-123', $admin->fresh()->password));
        $this->get(route('admin.profile'))->assertOk();
    }

    public function test_profile_and_password_validation_errors_are_preserved(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $this->actingAs($admin)->patch(route('admin.profile.update'), [
            'name' => '', 'email' => 'not-an-email',
        ])->assertSessionHasErrors(['name', 'email']);

        $this->actingAs($admin)->put(route('admin.profile.password'), [
            'current_password' => 'wrong-password', 'password' => 'short', 'password_confirmation' => 'mismatch',
        ])->assertSessionHasErrors(['current_password', 'password']);
    }
}
