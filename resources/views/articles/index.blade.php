@extends('layouts.app')

@section('title', 'Beranda — ArtikelRMA')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 mb-8 border-b border-dark-outline-variant">
    <div>
        <span class="font-label text-xs font-semibold uppercase tracking-widest text-crimson-accent">Edisi Editorial</span>
        <h1 class="font-headline text-3xl sm:text-4xl font-bold text-dark-on-surface tracking-tight mt-1">{{ __('Artikel Terbaru') }}</h1>
        <p class="text-dark-on-surface-variant mt-1.5 text-sm sm:text-base">{{ __('Baca tulisan pilihan dan bagikan pendapatmu di kolom komentar.') }}</p>
    </div>

    <form method="GET" action="{{ route('articles.index') }}" class="flex items-center gap-2 w-full sm:w-auto">
        <input type="text" name="q" value="{{ $search }}" placeholder="{{ __('Cari artikel atau topik...') }}"
            class="w-full sm:w-64 rounded-xl border border-dark-outline-variant bg-dark-surface-container-lowest text-dark-on-surface placeholder:text-dark-muted px-3.5 py-2 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
        <button type="submit" class="px-4 py-2 rounded-xl bg-crimson-primary hover:bg-crimson-hover text-white text-sm font-label font-semibold transition">
            {{ __('Cari') }}
        </button>
    </form>
</div>

@if ($articles->isEmpty())
    <div class="bg-dark-surface-container-lowest rounded-2xl border border-dark-outline-variant p-12 text-center">
        <p class="text-dark-on-surface-variant font-medium">{{ __('Belum ada artikel yang ditemukan.') }}</p>
        @if ($search !== '')
            <a href="{{ route('articles.index') }}" class="inline-block mt-3 text-sm text-crimson-accent hover:text-crimson-accent-hover hover:underline font-semibold">
                {{ __('Tampilkan semua artikel') }}
            </a>
        @endif
    </div>
@else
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
