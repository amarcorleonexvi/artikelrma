<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ArticleController extends Controller
{
    /**
     * Display the admin article management dashboard.
     */
    public function index(): View
    {
        $articles = Article::query()
            ->with('user')
            ->withCount('comments')
            ->latest()
            ->paginate(10);

        return view('admin.articles.index', [
            'articles' => $articles,
        ]);
    }

    /**
     * Show the form for creating a new article.
     */
    public function create(): View
    {
        return view('admin.articles.create', [
            'categories' => Article::CATEGORIES,
        ]);
    }

    /**
     * Store a newly created article in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', Rule::in(array_keys(Article::CATEGORIES))],
            'content' => ['required', 'string', 'min:10'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('articles', config('filesystems.public_disk', 'public'))
            : null;

        $request->user()->articles()->create([
            'title' => $validated['title'],
            'slug' => Article::generateUniqueSlug($validated['title']),
            'category' => $validated['category'],
            'content' => $validated['content'],
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Artikel berhasil dibuat.');
    }

    /**
     * Show the form for editing an existing article.
     */
    public function edit(Article $article): View
    {
        return view('admin.articles.edit', [
            'article' => $article,
            'categories' => Article::CATEGORIES,
        ]);
    }

    /**
     * Update the specified article in storage.
     */
    public function update(Request $request, Article $article): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', Rule::in(array_keys(Article::CATEGORIES))],
            'content' => ['required', 'string', 'min:10'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ]);

        $slug = $article->title === $validated['title']
            ? $article->slug
            : Article::generateUniqueSlug($validated['title'], $article->id);

        $imagePath = $article->image;

        $disk = config('filesystems.public_disk', 'public');

        if ($request->hasFile('image')) {
            if ($article->image) {
                Storage::disk($disk)->delete($article->image);
            }
            $imagePath = $request->file('image')->store('articles', $disk);
        } elseif ($request->boolean('remove_image') && $article->image) {
            Storage::disk($disk)->delete($article->image);
            $imagePath = null;
        }

        $article->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'category' => $validated['category'],
            'content' => $validated['content'],
            'image' => $imagePath,
        ]);

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Artikel berhasil diperbarui.');
    }

    /**
     * Remove the specified article from storage.
     */
    public function destroy(Article $article): RedirectResponse
    {
        if ($article->image) {
            Storage::disk(config('filesystems.public_disk', 'public'))->delete($article->image);
        }

        $article->delete();

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Artikel berhasil dihapus.');
    }
}
