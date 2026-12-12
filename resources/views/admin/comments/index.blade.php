@extends('layouts.app')

@section('title', 'Moderasi Komentar — Admin ArtikelRMA')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="font-headline text-2xl sm:text-3xl font-bold text-dark-on-surface">Moderasi Komentar</h1>
        <p class="text-sm text-dark-on-surface-variant mt-0.5">Pantau dan hapus komentar pengguna yang tidak sesuai.</p>
    </div>

    <a href="{{ route('admin.articles.index') }}" class="px-4 py-2 rounded-xl border border-dark-outline-variant bg-dark-surface-container-lowest text-dark-on-surface text-sm font-label font-medium hover:bg-dark-surface-container transition self-start">
        &larr; Kelola Artikel
    </a>
</div>

@if ($comments->isEmpty())
    <div class="bg-dark-surface-container-lowest rounded-2xl border border-dark-outline-variant p-10 text-center">
        <p class="text-dark-on-surface-variant font-medium">Belum ada komentar dari pengguna.</p>
    </div>
@else
    <div class="bg-dark-surface-container-lowest rounded-2xl border border-dark-outline-variant shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-dark-surface-container-low border-b border-dark-outline-variant text-dark-on-surface-variant font-label font-semibold">
                    <tr>
                        <th class="px-5 py-3.5">Pengguna</th>
                        <th class="px-5 py-3.5">Artikel</th>
                        <th class="px-5 py-3.5">Komentar</th>
                        <th class="px-5 py-3.5">Waktu</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-outline-variant">
                    @foreach ($comments as $comment)
                        <tr class="hover:bg-dark-surface-container-low transition" x-data="{ confirmDelete: false }">
                            <td class="px-5 py-4 font-semibold text-dark-on-surface whitespace-nowrap">{{ $comment->user->name }}</td>
                            <td class="px-5 py-4">
                                <a href="{{ route('articles.show', $comment->article) }}" class="text-crimson-accent hover:underline font-medium">
                                    {{ \Illuminate\Support\Str::limit($comment->article->title, 40) }}
                                </a>
                            </td>
                            <td class="px-5 py-4 text-dark-on-surface-variant max-w-md">{{ $comment->body }}</td>
                            <td class="px-5 py-4 text-dark-muted whitespace-nowrap tabular-nums">{{ $comment->created_at->diffForHumans() }}</td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <button type="button" x-show="!confirmDelete" @click="confirmDelete = true"
                                    class="text-danger hover:opacity-80 font-medium">
                                    Hapus
                                </button>
                                <div x-show="confirmDelete" x-cloak class="inline-flex items-center gap-2">
                                    <form method="POST" action="{{ route('admin.comments.destroy', $comment) }}">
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
        {{ $comments->links() }}
    </div>
@endif
@endsection
