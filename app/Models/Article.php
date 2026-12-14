<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable(['user_id', 'title', 'slug', 'category', 'content', 'image'])]
class Article extends Model
{
    use HasFactory;

    /**
     * Supported editorial categories (genres) and their descriptions.
     *
     * @var array<string, string>
     */
    public const CATEGORIES = [
        'Pendidikan & Literasi' => 'Metode belajar, dunia kampus, pengembangan diri',
        'Teknologi & AI' => 'Kecerdasan buatan, transformasi digital, keamanan siber',
        'Psikologi & Gaya Hidup' => 'Kesehatan mental, relasi sosial, produktivitas',
        'Sains & Sejarah' => 'Penemuan ilmiah, arkeologi, forensik, fenomena alam',
        'Ekonomi & Geopolitik' => 'Isu global, ketahanan pangan, bisnis, keuangan',
        'Opini & Esai' => 'Tulisan reflektif, budaya populer, sudut pandang sosial',
    ];

    /**
     * Use slug for route model binding.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /**
     * Author of the article.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Comments belonging to the article.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Get the public URL for the article's cover image.
     */
    public function imageUrl(): ?string
    {
        return $this->image ? Storage::disk(config('filesystems.public_disk', 'public'))->url($this->image) : null;
    }

    /**
     * Generate a unique URL slug from the given title.
     */
    public static function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'artikel';
        $slug = $baseSlug;
        $counter = 2;

        while (static::query()
            ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
            ->where('slug', $slug)
            ->exists()) {
            $slug = "{$baseSlug}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
