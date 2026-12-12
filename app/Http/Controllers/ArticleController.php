<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    /**
     * Display a paginated listing of articles.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('q', ''));

        $articles = Article::query()
            ->with('user')
            ->withCount('comments')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('articles.index', [
            'articles' => $articles,
            'search' => $search,
        ]);
    }

    /**
     * Display a single article with its comments.
     */
    public function show(Article $article): View
    {
        $article->load([
            'user',
            'comments' => fn ($query) => $query->with('user')->latest(),
        ]);

        return view('articles.show', [
            'article' => $article,
        ]);
    }
}
