<?php

namespace App\Providers;

use App\Models\Article;
use App\Models\Contact;
use App\Models\NavigationItem;
use App\Models\SupportMessage;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (app()->isProduction()) {
            URL::forceScheme('https');
        }

        View::composer('layouts.app', function ($view) {
            $footerContacts = Schema::hasTable('contacts')
                ? Contact::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get()
                : collect();

            $navItems = Schema::hasTable('navigation_items')
                ? NavigationItem::query()
                    ->where('is_active', true)
                    ->orderBy('sort_order')
                    ->orderBy('id')
                    ->get()
                : collect();

            $trendingArticles = Schema::hasTable('articles')
                ? Article::query()
                    ->withCount('comments')
                    ->orderByDesc('comments_count')
                    ->latest()
                    ->limit(5)
                    ->get()
                : collect();

            $navArticles = Schema::hasTable('articles')
                ? Article::query()
                    ->withCount('comments')
                    ->latest()
                    ->get()
                : collect();

            $navCategories = collect(Article::CATEGORIES)->map(function (string $description, string $name) use ($navArticles) {
                return [
                    'name' => $name,
                    'description' => $description,
                    'articles' => $navArticles->where('category', $name)->take(3)->values(),
                    'total' => $navArticles->where('category', $name)->count(),
                ];
            });

            $unreadSupportCount = (Auth::check() && Auth::user()->isAdmin() && Schema::hasTable('support_messages'))
                ? SupportMessage::query()->where('is_read_by_admin', false)->count()
                : 0;

            $view->with([
                'footerContacts' => $footerContacts,
                'navItems' => $navItems,
                'trendingArticles' => $trendingArticles,
                'navArticles' => $navArticles->take(8),
                'navCategories' => $navCategories,
                'unreadSupportCount' => $unreadSupportCount,
            ]);
        });
    }
}
