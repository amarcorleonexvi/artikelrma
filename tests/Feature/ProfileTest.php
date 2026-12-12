<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_profile_page(): void
    {
        $this->get(route('profile.edit'))
            ->assertRedirect(route('login'));
    }

    public function test_user_and_admin_can_update_profile_and_avatar(): void
    {
        Storage::fake('public');

        $user = User::factory()->create([
            'name' => 'Nama Lama',
            'email' => 'lama@example.com',
            'role' => 'user',
        ]);

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Pengaturan Profil');

        $avatar = UploadedFile::fake()->image('avatar.jpg');

        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'Nama Baru',
                'email' => 'baru@example.com',
                'avatar' => $avatar,
            ])
            ->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('baru@example.com', $user->email);
        $this->assertNotNull($user->avatar);
        Storage::disk('public')->assertExists($user->avatar);

        // Remove avatar
        $oldAvatar = $user->avatar;
        $this->actingAs($user)
            ->put(route('profile.update'), [
                'name' => 'Nama Baru',
                'email' => 'baru@example.com',
                'remove_avatar' => '1',
            ])
            ->assertRedirect(route('profile.edit'));

        $user->refresh();
        $this->assertNull($user->avatar);
        Storage::disk('public')->assertMissing($oldAvatar);
    }

    public function test_user_can_update_password_with_valid_current_password(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => 'password123',
        ]);

        // Wrong current password fails
        $this->actingAs($admin)
            ->put(route('profile.password.update'), [
                'current_password' => 'salah-password',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertSessionHasErrors('current_password');

        // Correct current password succeeds
        $this->actingAs($admin)
            ->put(route('profile.password.update'), [
                'current_password' => 'password123',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
            ->assertRedirect(route('profile.edit'));

        $admin->refresh();
        $this->assertTrue(Hash::check('newpassword123', $admin->password));
    }
}
