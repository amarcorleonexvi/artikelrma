<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BackHistoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_web_responses_disable_browser_back_cache_and_include_pageshow_reload(): void
    {
        $response = $this->get(route('articles.index'));

        $response->assertOk();
        $cacheControl = (string) $response->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('no-cache', $cacheControl);
        $this->assertSame('no-cache', $response->headers->get('Pragma'));
        $response->assertSee("window.addEventListener('pageshow'", false);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('data-reset-on-back="true"', false)
            ->assertSee('autocomplete="off"', false);

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('data-reset-on-back="true"', false)
            ->assertSee('autocomplete="off"', false);
    }

    public function test_logged_out_user_cannot_access_protected_pages_on_back(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('profile.edit'))
            ->assertOk();

        $this->post(route('logout'))
            ->assertRedirect(route('articles.index'));

        $this->assertGuest();

        $this->get(route('profile.edit'))
            ->assertRedirect(route('login'));

        $this->get(route('admin.articles.index'))
            ->assertRedirect(route('login'));
    }
}
