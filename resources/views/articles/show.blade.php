@extends('layouts.app')

@section('title', $article->title . ' — ArtikelRMA')

@section('content')
<div class="max-w-3xl mx-auto">
    <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-1.5 text-sm font-label font-semibold text-crimson-accent hover:text-crimson-accent-hover mb-6 transition">
        &larr; {{ __('Kembali ke daftar artikel') }}
    </a>

    <article class="bg-dark-surface-container-lowest rounded-2xl border border-dark-outline-variant p-6 sm:p-10 shadow-sm">
        <header class="mb-8 pb-6 border-b border-dark-outline-variant text-center">
            <a href="{{ route('articles.index', ['category' => $article->category]) }}" class="inline-block font-label text-xs font-bold uppercase tracking-widest text-crimson-accent hover:underline mb-3">
                {{ $article->category }}
            </a>
            <h1 class="font-headline text-3xl sm:text-4xl font-bold text-dark-on-surface leading-tight mb-4">
                {{ $article->title }}
            </h1>
            <div class="flex flex-wrap items-center justify-center gap-3 text-xs sm:text-sm text-dark-muted">
                <span>{{ __('Ditulis oleh') }} <strong class="text-dark-on-surface uppercase tracking-wider font-label">{{ $article->user->name }}</strong></span>
                <span>&bull;</span>
                <span>{{ $article->created_at->translatedFormat('d M Y, H:i') }}</span>
                <span>&bull;</span>
                <span class="text-crimson-accent font-medium">{{ $article->comments->count() }} {{ __('komentar') }}</span>
            </div>
        </header>

        @if ($article->imageUrl())
            <div class="mb-8 overflow-hidden rounded-xl border border-dark-outline-variant">
                <img src="{{ $article->imageUrl() }}" alt="{{ $article->title }}" class="w-full max-h-96 object-cover">
            </div>
        @endif

        <div class="text-dark-on-surface-variant text-base leading-relaxed whitespace-pre-line">
            {{ $article->content }}
        </div>
    </article>

    <section class="mt-8 bg-dark-surface-container-lowest rounded-2xl border border-dark-outline-variant p-6 sm:p-8 shadow-sm">
        <h2 class="font-headline text-lg font-bold text-dark-on-surface mb-4">
            {{ __('Komentar') }} ({{ $article->comments->count() }})
        </h2>

        @auth
            <form method="POST" action="{{ route('comments.store', $article) }}" class="mb-8">
                @csrf
                <label for="body" class="block text-sm font-label font-medium text-dark-on-surface mb-2">{{ __('Tulis Komentar') }}</label>
                <textarea id="body" name="body" rows="3" required placeholder="Bagikan pendapatmu tentang artikel ini..."
                    class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface placeholder:text-dark-muted px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">{{ old('body') }}</textarea>
                @error('body')
                    <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
                @enderror
                <div class="mt-3 flex justify-end">
                    <button type="submit" class="px-5 py-2 rounded-xl bg-crimson-primary hover:bg-crimson-hover text-white text-sm font-label font-semibold transition shadow-sm">
                        {{ __('Kirim Komentar') }}
                    </button>
                </div>
            </form>
        @else
            <div class="mb-8 rounded-xl bg-dark-surface-container-low border border-dark-outline-variant p-4 text-sm text-dark-on-surface-variant">
                Silakan <a href="{{ route('login') }}" class="text-crimson-accent font-semibold hover:underline">{{ __('Masuk') }}</a>
                atau <a href="{{ route('register') }}" class="text-crimson-accent font-semibold hover:underline">{{ __('Daftar') }}</a>
                untuk menambahkan komentar.
            </div>
        @endauth

        @if ($article->comments->isEmpty())
            <p class="text-sm text-dark-muted">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
        @else
            <div class="space-y-4">
                @foreach ($article->comments as $comment)
                    <div class="rounded-xl border border-dark-outline-variant bg-dark-surface-container-low p-4" x-data="{ confirmDelete: false }">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    @if ($comment->user->avatarUrl())
                                        <img src="{{ $comment->user->avatarUrl() }}" alt="{{ $comment->user->name }}" class="w-6 h-6 rounded-full object-cover border border-dark-outline-variant">
                                    @endif
                                    <span class="font-semibold text-sm text-dark-on-surface">{{ $comment->user->name }}</span>
                                    @if ($comment->user->isAdmin())
                                        <span class="px-2 py-0.5 rounded-full text-[11px] font-medium bg-dark-primary-container text-dark-on-primary-container">Admin</span>
                                    @endif
                                    <span class="text-xs text-dark-muted">{{ $comment->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="mt-2 text-sm text-dark-on-surface-variant whitespace-pre-line">{{ $comment->body }}</p>
                            </div>

                            @auth
                                @if (auth()->user()->isAdmin())
                                    <div class="shrink-0">
                                        <button type="button" x-show="!confirmDelete" @click="confirmDelete = true"
                                            class="text-xs font-medium text-crimson-accent hover:text-crimson-accent-hover">
                                            Hapus
                                        </button>
                                        <div x-show="confirmDelete" x-cloak class="flex items-center gap-2">
                                            <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-danger text-white text-xs font-medium hover:bg-crimson-hover">
                                                    Ya, Hapus
                                                </button>
                                            </form>
                                            <button type="button" @click="confirmDelete = false" class="text-xs text-dark-muted hover:text-dark-on-surface">
                                                Batal
                                            </button>
                                        </div>
                                    </div>
                                @endif
                            @endauth
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
