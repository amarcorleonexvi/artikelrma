@extends('layouts.app')

@section('title', 'Kelola Artikel — Admin ArtikelRMA')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="font-headline text-2xl sm:text-3xl font-bold text-dark-on-surface">Kelola Artikel</h1>
        <p class="text-sm text-dark-on-surface-variant mt-0.5">Buat, ubah, atau hapus artikel yang tampil di halaman publik.</p>
    </div>

    <div class="flex flex-wrap items-center gap-3">
        <a href="{{ route('admin.comments.index') }}" class="px-4 py-2 rounded-xl border border-dark-outline-variant bg-dark-surface-container-lowest text-dark-on-surface text-sm font-label font-medium hover:bg-dark-surface-container transition">
            Moderasi Komentar
        </a>
        <a href="{{ route('admin.articles.create') }}" class="px-4 py-2 rounded-xl bg-crimson-primary text-white text-sm font-label font-semibold hover:bg-crimson-hover transition shadow-sm">
            + Tambah Artikel
        </a>
    </div>
</div>

@if ($articles->isEmpty())
    <div class="bg-dark-surface-container-lowest rounded-2xl border border-dark-outline-variant p-10 text-center">
        <p class="text-dark-on-surface-variant font-medium">Belum ada artikel.</p>
        <a href="{{ route('admin.articles.create') }}" class="inline-block mt-3 text-sm text-crimson-accent font-semibold hover:underline">
            Buat artikel pertama &rarr;
        </a>
    </div>
@else
    <div class="bg-dark-surface-container-lowest rounded-2xl border border-dark-outline-variant shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-dark-surface-container-low border-b border-dark-outline-variant text-dark-on-surface-variant font-label font-semibold">
                    <tr>
                        <th class="px-5 py-3.5">Judul</th>
                        <th class="px-5 py-3.5">Penulis</th>
                        <th class="px-5 py-3.5">Komentar</th>
                        <th class="px-5 py-3.5">Tanggal</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-outline-variant">
                    @foreach ($articles as $article)
                        <tr class="hover:bg-dark-surface-container-low transition" x-data="{ confirmDelete: false }">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($article->imageUrl())
                                        <img src="{{ $article->imageUrl() }}" alt="{{ $article->title }}" class="w-14 h-10 rounded-lg object-cover border border-dark-outline-variant shrink-0">
                                    @endif
                                    <div>
                                        <a href="{{ route('articles.show', $article) }}" class="font-semibold text-dark-on-surface hover:text-crimson-accent transition">
                                            {{ $article->title }}
                                        </a>
                                        <div class="flex items-center gap-2 text-xs text-dark-muted mt-0.5">
                                            <span class="text-crimson-accent font-medium">{{ $article->category }}</span>
                                            <span>&bull;</span>
                                            <span>/{{ $article->slug }}</span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-dark-on-surface-variant">{{ $article->user->name }}</td>
                            <td class="px-5 py-4 text-dark-on-surface-variant tabular-nums">{{ $article->comments_count }}</td>
                            <td class="px-5 py-4 text-dark-muted tabular-nums">{{ $article->created_at->format('d M Y') }}</td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-3" x-show="!confirmDelete">
                                    <a href="{{ route('admin.articles.edit', $article) }}" class="text-crimson-accent hover:text-crimson-accent-hover font-medium">
                                        Edit
                                    </a>
                                    <button type="button" @click="confirmDelete = true" class="text-danger hover:opacity-80 font-medium">
                                        Hapus
                                    </button>
                                </div>

                                <div x-show="confirmDelete" x-cloak class="inline-flex items-center gap-2">
                                    <form method="POST" action="{{ route('admin.articles.destroy', $article) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-2.5 py-1 rounded-lg bg-danger text-white text-xs font-semibold hover:bg-crimson-hover">
                                            Ya, Hapus
                                        </button>
                                    </form>
                                    <button type="button" @click="confirmDelete = false" class="text-xs text-dark-muted hover:text-dark-on-surface">
                                        Batal
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $articles->links() }}
    </div>
@endif
@endsection
