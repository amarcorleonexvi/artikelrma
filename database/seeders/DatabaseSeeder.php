<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Comment;
use App\Models\Contact;
use App\Models\NavigationItem;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@artikelrma.test'],
            [
                'name' => 'Admin ArtikelRMA',
                'password' => 'password',
                'role' => 'admin',
            ],
        );

        $user = User::query()->firstOrCreate(
            ['email' => 'user@artikelrma.test'],
            [
                'name' => 'Pembaca ArtikelRMA',
                'password' => 'password',
                'role' => 'user',
            ],
        );

        $article = Article::query()->firstOrCreate(
            ['slug' => 'selamat-datang-di-artikelrma'],
            [
                'user_id' => $admin->id,
                'title' => 'Selamat Datang di ArtikelRMA',
                'category' => 'Teknologi & AI',
                'content' => "Selamat datang di website ArtikelRMA!\n\nAplikasi ini dibangun menggunakan Laravel, Blade, Tailwind CSS, Alpine.js, dan PostgreSQL (Supabase).\n\nSilakan daftar atau masuk untuk menambahkan komentar pada artikel.",
            ],
        );

        if ($article->comments()->count() === 0) {
            Comment::create([
                'article_id' => $article->id,
                'user_id' => $user->id,
                'body' => 'Artikel yang sangat bermanfaat dan tampilannya bersih!',
            ]);
        }

        $defaultContacts = [
            [
                'label' => 'Email',
                'type' => 'email',
                'value' => 'halo@artikelrma.test',
                'url' => 'mailto:halo@artikelrma.test',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'label' => 'Instagram',
                'type' => 'instagram',
                'value' => '@artikelrma',
                'url' => 'https://instagram.com/artikelrma',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'label' => 'WhatsApp',
                'type' => 'whatsapp',
                'value' => '+62 812-3456-7890',
                'url' => 'https://wa.me/6281234567890',
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($defaultContacts as $contact) {
            Contact::query()->firstOrCreate(
                ['label' => $contact['label'], 'value' => $contact['value']],
                $contact,
            );
        }

        NavigationItem::query()->firstOrCreate(
            ['label' => 'Tentang', 'url' => '/articles/selamat-datang-di-artikelrma'],
            [
                'open_in_new_tab' => false,
                'is_active' => true,
                'sort_order' => 1,
            ],
        );
    }
}
