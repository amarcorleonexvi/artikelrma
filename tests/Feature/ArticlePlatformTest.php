<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArticlePlatformTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_can_view_article_list_and_search(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        Article::create([
            'user_id' => $admin->id,
            'title' => 'Belajar Laravel 13',
            'slug' => 'belajar-laravel-13',
            'content' => 'Panduan lengkap belajar Laravel 13 dari dasar.',
        ]);

        Article::create([
            'user_id' => $admin->id,
            'title' => 'Tips Tailwind CSS',
            'slug' => 'tips-tailwind-css',
            'content' => 'Cara membuat tampilan modern dengan cepat.',
        ]);

        $this->get(route('articles.index'))
            ->assertOk()
            ->assertSee('Belajar Laravel 13')
            ->assertSee('Tips Tailwind CSS');

        $this->get(route('articles.index', ['q' => 'Tailwind']))
            ->assertOk()
            ->assertSee('Tips Tailwind CSS')
            ->assertSee('value="Tailwind"', false);
    }

    public function test_user_can_register_with_default_user_role_and_comment_on_article(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $article = Article::create([
            'user_id' => $admin->id,
            'title' => 'Artikel Pertama',
            'slug' => 'artikel-pertama',
            'content' => 'Konten artikel pertama yang informatif.',
        ]);

        $this->post(route('register.store'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('articles.index'));

        $user = User::where('email', 'budi@example.com')->firstOrFail();
        $this->assertSame('user', $user->role);
        $this->assertAuthenticatedAs($user);

        $this->post(route('comments.store', $article), [
            'body' => 'Terima kasih atas artikelnya!',
        ])->assertRedirect(route('articles.show', $article));

        $this->assertDatabaseHas('comments', [
            'article_id' => $article->id,
            'user_id' => $user->id,
            'body' => 'Terima kasih atas artikelnya!',
        ]);
    }

    public function test_guest_and_regular_user_cannot_access_admin_routes(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        $article = Article::create([
            'user_id' => $user->id,
            'title' => 'Artikel Uji',
            'slug' => 'artikel-uji',
            'content' => 'Konten artikel uji coba.',
        ]);
        $comment = Comment::create([
            'article_id' => $article->id,
            'user_id' => $user->id,
            'body' => 'Komentar uji coba.',
        ]);

        $this->get(route('admin.articles.index'))->assertRedirect(route('login'));
        $this->post(route('comments.store', $article), ['body' => 'Guest'])->assertRedirect(route('login'));

        $this->actingAs($user)
            ->get(route('admin.articles.index'))
            ->assertForbidden();

        $this->actingAs($user)
            ->delete(route('admin.comments.destroy', $comment))
            ->assertForbidden();
    }

    public function test_admin_can_crud_articles_and_delete_comments(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);

        // Create two articles with the same title to verify unique slug generation
        $this->actingAs($admin)
            ->post(route('admin.articles.store'), [
                'title' => 'Panduan PostgreSQL',
                'category' => 'Teknologi & AI',
                'content' => 'Menggunakan PostgreSQL Supabase dengan Laravel.',
            ])
            ->assertRedirect(route('admin.articles.index'));

        $this->actingAs($admin)
            ->post(route('admin.articles.store'), [
                'title' => 'Panduan PostgreSQL',
                'category' => 'Teknologi & AI',
                'content' => 'Artikel kedua dengan judul yang sama.',
            ])
            ->assertRedirect(route('admin.articles.index'));

        $first = Article::where('slug', 'panduan-postgresql')->firstOrFail();
        $second = Article::where('slug', 'panduan-postgresql-2')->firstOrFail();

        // Update article
        $this->actingAs($admin)
            ->put(route('admin.articles.update', $first), [
                'title' => 'Panduan PostgreSQL Lengkap',
                'category' => 'Pendidikan & Literasi',
                'content' => 'Konten yang telah diperbarui oleh admin.',
            ])
            ->assertRedirect(route('admin.articles.index'));

        $first->refresh();
        $this->assertSame('panduan-postgresql-lengkap', $first->slug);

        // User comments, then admin moderates/deletes it
        $comment = Comment::create([
            'article_id' => $first->id,
            'user_id' => $user->id,
            'body' => 'Komentar spam yang perlu dihapus.',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.comments.index'))
            ->assertOk()
            ->assertSee('Komentar spam yang perlu dihapus.');

        $this->actingAs($admin)
            ->delete(route('admin.comments.destroy', $comment))
            ->assertRedirect();

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);

        // Delete article
        $this->actingAs($admin)
            ->delete(route('admin.articles.destroy', $second))
            ->assertRedirect(route('admin.articles.index'));

        $this->assertDatabaseMissing('articles', ['id' => $second->id]);
    }

    public function test_admin_can_upload_replace_and_remove_article_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);

        $firstImage = UploadedFile::fake()->image('cover1.jpg');

        $this->actingAs($admin)
            ->post(route('admin.articles.store'), [
                'title' => 'Artikel Dengan Gambar',
                'category' => 'Sains & Sejarah',
                'content' => 'Konten artikel yang memiliki gambar sampul.',
                'image' => $firstImage,
            ])
            ->assertRedirect(route('admin.articles.index'));

        $article = Article::where('slug', 'artikel-dengan-gambar')->firstOrFail();
        $this->assertNotNull($article->image);
        Storage::disk('public')->assertExists($article->image);

        // Public detail page shows the image
        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee($article->imageUrl(), false);

        // Replace image
        $oldPath = $article->image;
        $secondImage = UploadedFile::fake()->image('cover2.png');

        $this->actingAs($admin)
            ->put(route('admin.articles.update', $article), [
                'title' => 'Artikel Dengan Gambar',
                'category' => 'Sains & Sejarah',
                'content' => 'Konten diperbarui dengan gambar baru.',
                'image' => $secondImage,
            ])
            ->assertRedirect(route('admin.articles.index'));

        $article->refresh();
        $this->assertNotSame($oldPath, $article->image);
        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($article->image);

        // Delete article also deletes its image
        $currentPath = $article->image;
        $this->actingAs($admin)
            ->delete(route('admin.articles.destroy', $article))
            ->assertRedirect(route('admin.articles.index'));

        Storage::disk('public')->assertMissing($currentPath);
    }
}
