@extends('layouts.app')

@section('title', 'Beranda — ArtikelRMA')

@section('content')
@if ($articles->isEmpty())
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 mb-8 border-b border-dark-outline-variant">
        <div>
            <span class="font-label text-xs font-semibold uppercase tracking-widest text-crimson-accent">{{ $selectedCategory !== '' ? $selectedCategory : 'Edisi Editorial' }}</span>
            <h1 class="font-headline text-3xl sm:text-4xl font-bold text-dark-on-surface tracking-tight mt-1">{{ __('Artikel Terbaru') }}</h1>
            <p class="text-dark-on-surface-variant mt-1.5 text-sm sm:text-base">{{ __('Baca tulisan pilihan dan bagikan pendapatmu di kolom komentar.') }}</p>
        </div>
    </div>

    <div class="bg-dark-surface-container-lowest rounded-2xl border border-dark-outline-variant p-12 text-center">
        <p class="text-dark-on-surface-variant font-medium">{{ __('Belum ada artikel yang ditemukan.') }}</p>
        @if ($search !== '' || $selectedCategory !== '')
            <a href="{{ route('articles.index') }}" class="inline-block mt-3 text-sm text-crimson-accent hover:text-crimson-accent-hover hover:underline font-semibold">
                {{ __('Tampilkan semua artikel') }}
            </a>
        @endif
    </div>
@elseif ($search === '' && $selectedCategory === '' && $articles->currentPage() === 1)
    @php
        $leadArticle = $articles->first();
        $leftStories = $articles->slice(1, 2);
        $sidebarStories = ($trendingArticles ?? $articles)->take(4);
        $remainingArticles = $articles->slice(3);
    @endphp

    <!-- Asymmetric 3-Column Magazine Hero Grid -->
    <section aria-label="Sorotan utama editorial" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start pb-12 border-b border-dark-outline-variant">
        <!-- Left Column (3 cols): Two Stacked Visual Feature Stories -->
        <div class="lg:col-span-3 flex flex-col divide-y divide-dark-outline-variant order-2 lg:order-1">
            @forelse ($leftStories as $story)
                <article class="{{ $loop->first ? 'pb-6' : 'pt-6' }} flex flex-col gap-2.5">
                    <a href="{{ route('articles.show', $story) }}" class="group flex flex-col gap-2 rounded-md">
                        @if ($story->imageUrl())
                            <div class="aspect-video w-full overflow-hidden rounded-lg bg-dark-surface-container">
                                <img src="{{ $story->imageUrl() }}" alt="{{ $story->title }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                            </div>
                        @endif
                        <h2 class="font-headline text-lg font-bold text-dark-on-surface group-hover:text-crimson-accent transition leading-snug">
                            {{ $story->title }}
                        </h2>
                    </a>
                    <div class="flex items-center gap-2 text-xs text-dark-muted">
                        <span class="font-label uppercase tracking-wider text-dark-on-surface-variant">{{ $story->user->name }}</span>
                        <span>&bull;</span>
                        <span class="tabular-nums">{{ $story->comments_count }} {{ __('komentar') }}</span>
                    </div>
                </article>
            @empty
                <div class="text-xs text-dark-muted py-4">
                    <p class="font-label uppercase tracking-wider text-crimson-accent mb-1">Redaksi</p>
                    <p>Tambahkan artikel baru di dashboard Admin untuk mengisi kolom sorotan kiri.</p>
                </div>
            @endforelse
        </div>

        <!-- Center Column (6 cols): Dominant Lead Hero Story -->
        <div class="lg:col-span-6 lg:border-x lg:border-dark-outline-variant lg:px-8 order-1 lg:order-2">
            <article class="flex flex-col gap-4">
                <a href="{{ route('articles.show', $leadArticle) }}" class="group flex flex-col gap-3 rounded-md">
                    @if ($leadArticle->imageUrl())
                        <div class="aspect-video w-full overflow-hidden rounded-xl bg-dark-surface-container border border-dark-outline-variant">
                            <img src="{{ $leadArticle->imageUrl() }}" alt="{{ $leadArticle->title }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                        </div>
                    @endif
                    <h1 class="font-headline text-3xl sm:text-4xl font-bold text-dark-on-surface text-center group-hover:text-crimson-accent transition leading-tight pt-1">
                        {{ $leadArticle->title }}
                    </h1>
                </a>
                <p class="text-dark-on-surface-variant text-center text-sm sm:text-base max-w-xl mx-auto leading-relaxed">
                    {{ \Illuminate\Support\Str::limit(strip_tags($leadArticle->content), 160) }}
                </p>
                <div class="flex items-center justify-center gap-2.5 pt-1 text-xs">
                    <span class="font-label uppercase tracking-wider text-dark-on-surface font-semibold">{{ $leadArticle->user->name }}</span>
                    <span class="text-dark-muted">&bull;</span>
                    <span class="text-dark-muted tabular-nums">{{ $leadArticle->created_at->diffForHumans() }}</span>
                    <span class="text-dark-muted">&bull;</span>
                    <span class="text-crimson-accent font-medium tabular-nums">{{ $leadArticle->comments_count }} {{ __('komentar') }}</span>
                </div>
            </article>
        </div>

        <!-- Right Column (3 cols): Pilihan Pembaca -->
        <div class="lg:col-span-3 flex flex-col divide-y divide-dark-outline-variant order-3">
            <div class="pb-3 flex items-center justify-between">
                <span class="font-label text-xs font-bold uppercase tracking-wider text-crimson-accent">Pilihan Pembaca</span>
                <span class="material-symbols-outlined text-base text-crimson-accent" aria-hidden="true">trending_up</span>
            </div>

            @foreach ($sidebarStories as $sideArticle)
                <article class="py-4">
                    <a href="{{ route('articles.show', $sideArticle) }}" class="group flex items-start justify-between gap-3">
                        <div class="flex flex-col gap-1.5 flex-1 min-w-0">
                            <h2 class="font-headline text-sm font-bold text-dark-on-surface group-hover:text-crimson-accent transition leading-snug">
                                {{ $sideArticle->title }}
                            </h2>
                            <span class="font-label text-[11px] uppercase tracking-wider text-dark-muted">{{ $sideArticle->user->name }}</span>
                        </div>
                        @if ($sideArticle->imageUrl())
                            <img src="{{ $sideArticle->imageUrl() }}" alt="{{ $sideArticle->title }}" class="w-16 h-16 rounded-lg object-cover border border-dark-outline-variant shrink-0">
                        @endif
                    </a>
                </article>
            @endforeach
        </div>
    </section>

    <!-- Artikel Terbaru Lainnya -->
    <section class="pt-10">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
            <div>
                <h2 class="font-headline text-2xl font-bold text-dark-on-surface tracking-tight">{{ __('Artikel Terbaru') }}</h2>
                <p class="text-dark-on-surface-variant mt-1 text-sm">{{ __('Baca tulisan pilihan dan bagikan pendapatmu di kolom komentar.') }}</p>
            </div>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($remainingArticles->isNotEmpty() ? $remainingArticles : $articles as $article)
                <article class="group bg-dark-surface-container-lowest rounded-2xl border border-dark-outline-variant overflow-hidden flex flex-col justify-between hover:border-crimson-primary transition">
                    <div>
                        @if ($article->imageUrl())
                            <a href="{{ route('articles.show', $article) }}" class="block aspect-video bg-dark-surface-container overflow-hidden">
                                <img src="{{ $article->imageUrl() }}" alt="{{ $article->title }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                            </a>
                        @endif
                        <div class="p-6">
                            <div class="flex items-center justify-between text-xs text-dark-muted mb-3">
                                <span class="font-label uppercase tracking-wider text-dark-on-surface-variant">{{ $article->user->name }}</span>
                                <span>{{ $article->created_at->diffForHumans() }}</span>
                            </div>
                            <h3 class="font-headline text-lg font-bold text-dark-on-surface leading-snug mb-2">
                                <a href="{{ route('articles.show', $article) }}" class="group-hover:text-crimson-accent transition">
                                    {{ $article->title }}
                                </a>
                            </h3>
                            <p class="text-sm text-dark-on-surface-variant leading-relaxed line-clamp-3">
                                {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 140) }}
                            </p>
                        </div>
                    </div>

                    <div class="mx-6 mb-6 pt-4 border-t border-dark-outline-variant flex items-center justify-between text-xs">
                        <span class="text-dark-muted font-medium tabular-nums">{{ $article->comments_count }} {{ __('komentar') }}</span>
                        <a href="{{ route('articles.show', $article) }}" class="text-crimson-accent hover:text-crimson-accent-hover font-label font-semibold hover:underline">
                            {{ __('Baca selengkapnya') }} &rarr;
                        </a>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $articles->links() }}
        </div>
    </section>
@else
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 mb-8 border-b border-dark-outline-variant">
        <div>
            <span class="font-label text-xs font-semibold uppercase tracking-widest text-crimson-accent">
                {{ $selectedCategory !== '' ? $selectedCategory : 'Pencarian' }}
            </span>
            <h1 class="font-headline text-3xl font-bold text-dark-on-surface tracking-tight mt-1">
                {{ $selectedCategory !== '' ? $selectedCategory : __('Artikel Terbaru') }}
            </h1>
            @if ($search !== '')
                <p class="text-dark-on-surface-variant mt-1 text-sm">Hasil pencarian untuk: <strong class="text-dark-on-surface">"{{ $search }}"</strong></p>
            @endif
        </div>

        <form method="GET" action="{{ route('articles.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
            <input type="text" name="q" value="{{ $search }}" placeholder="{{ __('Cari artikel atau topik...') }}"
                class="w-full sm:w-64 rounded-xl border border-dark-outline-variant bg-dark-surface-container-lowest text-dark-on-surface placeholder:text-dark-muted px-3.5 py-2 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
            <button type="submit" class="px-4 py-2 rounded-xl bg-crimson-primary hover:bg-crimson-hover text-white text-sm font-label font-semibold transition">
                {{ __('Cari') }}
            </button>
        </form>
    </div>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($articles as $article)
            <article class="group bg-dark-surface-container-lowest rounded-2xl border border-dark-outline-variant overflow-hidden flex flex-col justify-between hover:border-crimson-primary transition">
                <div>
                    @if ($article->imageUrl())
                        <a href="{{ route('articles.show', $article) }}" class="block aspect-video bg-dark-surface-container overflow-hidden">
                            <img src="{{ $article->imageUrl() }}" alt="{{ $article->title }}" class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105">
                        </a>
                    @endif
                    <div class="p-6">
                        <div class="flex items-center justify-between text-xs text-dark-muted mb-3">
                            <span class="font-label uppercase tracking-wider text-dark-on-surface-variant">{{ $article->user->name }}</span>
                            <span>{{ $article->created_at->diffForHumans() }}</span>
                        </div>
                        <h2 class="font-headline text-lg font-bold text-dark-on-surface leading-snug mb-2">
                            <a href="{{ route('articles.show', $article) }}" class="group-hover:text-crimson-accent transition">
                                {{ $article->title }}
                            </a>
                        </h2>
                        <p class="text-sm text-dark-on-surface-variant leading-relaxed line-clamp-3">
                            {{ \Illuminate\Support\Str::limit(strip_tags($article->content), 140) }}
                        </p>
                    </div>
                </div>

                <div class="mx-6 mb-6 pt-4 border-t border-dark-outline-variant flex items-center justify-between text-xs">
                    <span class="text-dark-muted font-medium tabular-nums">{{ $article->comments_count }} {{ __('komentar') }}</span>
                    <a href="{{ route('articles.show', $article) }}" class="text-crimson-accent hover:text-crimson-accent-hover font-label font-semibold hover:underline">
                        {{ __('Baca selengkapnya') }} &rarr;
                    </a>
                </div>
            </article>
        @endforeach
    </div>

    <div class="mt-8">
        {{ $articles->links() }}
    </div>
@endif
@endsection
