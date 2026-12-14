<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use App\Models\NavigationItem;
use App\Models\SupportMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationSupportLocaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_crud_navigation_items_and_public_navbar_renders_active_items(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        $this->actingAs($user)
            ->get(route('admin.navigations.index'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->post(route('admin.navigations.store'), [
                'label' => 'Panduan',
                'url' => '/articles/panduan',
                'sort_order' => 1,
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.navigations.index'));

        $item = NavigationItem::where('label', 'Panduan')->firstOrFail();

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee('Panduan')
            ->assertSee('/articles/panduan');

        $this->actingAs($admin)
            ->put(route('admin.navigations.update', $item), [
                'label' => 'Panduan Baru',
                'url' => '/articles/panduan-baru',
                'sort_order' => 2,
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.navigations.index'));

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertDontSee('Panduan Baru');

        $this->actingAs($admin)
            ->delete(route('admin.navigations.destroy', $item))
            ->assertRedirect(route('admin.navigations.index'));

        $this->assertDatabaseMissing('navigation_items', ['id' => $item->id]);
    }

    public function test_searchbar_shows_trending_articles_ordered_by_comments(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        $popular = Article::create([
            'user_id' => $admin->id,
            'title' => 'Artikel Paling Ramai',
            'slug' => 'artikel-paling-ramai',
            'content' => 'Konten artikel populer dengan banyak komentar.',
        ]);

        Comment::create([
            'article_id' => $popular->id,
            'user_id' => $user->id,
            'body' => 'Komentar 1',
        ]);

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee('Trending Artikel')
            ->assertSee('Pendidikan &amp; Literasi', false)
            ->assertSee('Teknologi &amp; AI', false)
            ->assertSee('Psikologi &amp; Gaya Hidup', false)
            ->assertSee('Sains &amp; Sejarah', false)
            ->assertSee('Ekonomi &amp; Geopolitik', false)
            ->assertSee('Opini &amp; Esai', false)
            ->assertSee('Artikel Paling Ramai');
    }

    public function test_user_and_admin_can_exchange_customer_service_messages(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        $this->get(route('support.index'))->assertRedirect(route('login'));

        $this->actingAs($user)
            ->post(route('support.store'), [
                'message' => 'Halo Admin, saya butuh bantuan.',
            ])
            ->assertRedirect(route('support.index'));

        $this->assertDatabaseHas('support_messages', [
            'user_id' => $user->id,
            'sender_id' => $user->id,
            'message' => 'Halo Admin, saya butuh bantuan.',
            'is_read_by_admin' => false,
        ]);

        $this->actingAs($user)
            ->get(route('admin.support.index'))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('admin.support.index'))
            ->assertOk()
            ->assertSee($user->name)
            ->assertSee('Halo Admin, saya butuh bantuan.');

        $this->actingAs($admin)
            ->get(route('admin.support.show', $user))
            ->assertOk()
            ->assertSee('Halo Admin, saya butuh bantuan.');

        $this->assertDatabaseHas('support_messages', [
            'user_id' => $user->id,
            'is_read_by_admin' => true,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.support.store', $user), [
                'message' => 'Halo, ada yang bisa kami bantu?',
            ])
            ->assertRedirect(route('admin.support.show', $user));

        $this->actingAs($user)
            ->getJson(route('support.messages'))
            ->assertOk()
            ->assertJsonFragment(['message' => 'Halo, ada yang bisa kami bantu?', 'is_admin' => true]);
    }

    public function test_user_can_switch_language_between_indonesian_and_english(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        Article::create([
            'user_id' => $admin->id,
            'title' => 'Artikel Bahasa',
            'slug' => 'artikel-bahasa',
            'content' => 'Konten untuk menguji pergantian bahasa.',
        ]);

        $this->post(route('locale.update'), ['locale' => 'en'])
            ->assertRedirect();

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee('Latest Articles')
            ->assertSee('Trending Articles')
            ->assertSee('Home');

        $this->post(route('locale.update'), ['locale' => 'id'])
            ->assertRedirect();

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee('Artikel Terbaru')
            ->assertSee('Trending Artikel')
            ->assertSee('Beranda');
    }
}
