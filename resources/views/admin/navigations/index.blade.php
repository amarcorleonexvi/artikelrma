@extends('layouts.app')

@section('title', 'Kelola Navigasi — Admin ArtikelRMA')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="font-headline text-2xl sm:text-3xl font-bold text-dark-on-surface">Kelola Navigasi</h1>
        <p class="text-sm text-dark-on-surface-variant mt-0.5">Tambah, ubah, atau hapus tautan menu navigasi yang tampil di header website.</p>
    </div>

    <div class="flex items-center gap-3">
        <a href="{{ route('admin.articles.index') }}" class="px-4 py-2 rounded-xl border border-dark-outline-variant bg-dark-surface-container-lowest text-dark-on-surface text-sm font-label font-medium hover:bg-dark-surface-container transition">
            &larr; Kelola Artikel
        </a>
        <a href="{{ route('admin.navigations.create') }}" class="px-4 py-2 rounded-xl bg-crimson-primary text-white text-sm font-label font-semibold hover:bg-crimson-hover transition shadow-sm">
            + Tambah Menu
        </a>
    </div>
</div>

@if ($items->isEmpty())
    <div class="bg-dark-surface-container-lowest rounded-2xl border border-dark-outline-variant p-10 text-center">
        <p class="text-dark-on-surface-variant font-medium">Belum ada menu navigasi tambahan.</p>
        <a href="{{ route('admin.navigations.create') }}" class="inline-block mt-3 text-sm text-crimson-accent font-semibold hover:underline">
            Tambah menu pertama &rarr;
        </a>
    </div>
@else
    <div class="bg-dark-surface-container-lowest rounded-2xl border border-dark-outline-variant shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-dark-surface-container-low border-b border-dark-outline-variant text-dark-on-surface-variant font-label font-semibold">
                    <tr>
                        <th class="px-5 py-3.5">Urutan</th>
                        <th class="px-5 py-3.5">Label</th>
                        <th class="px-5 py-3.5">URL</th>
                        <th class="px-5 py-3.5">Tab Baru</th>
                        <th class="px-5 py-3.5">Status</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-dark-outline-variant">
                    @foreach ($items as $item)
                        <tr class="hover:bg-dark-surface-container-low transition" x-data="{ confirmDelete: false }">
                            <td class="px-5 py-4 text-dark-muted tabular-nums">{{ $item->sort_order }}</td>
                            <td class="px-5 py-4 font-semibold text-dark-on-surface">{{ $item->label }}</td>
                            <td class="px-5 py-4 text-dark-on-surface-variant truncate max-w-xs">{{ $item->url }}</td>
                            <td class="px-5 py-4 text-dark-muted">{{ $item->open_in_new_tab ? 'Ya' : 'Tidak' }}</td>
                            <td class="px-5 py-4">
                                @if ($item->is_active)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-success-container text-on-success-container">Aktif</span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-dark-surface-container text-dark-muted">Nonaktif</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right whitespace-nowrap">
                                <div class="inline-flex items-center gap-3" x-show="!confirmDelete">
                                    <a href="{{ route('admin.navigations.edit', $item) }}" class="text-crimson-accent hover:text-crimson-accent-hover font-medium">
                                        Edit
                                    </a>
                                    <button type="button" @click="confirmDelete = true" class="text-danger hover:opacity-80 font-medium">
                                        Hapus
                                    </button>
                                </div>

                                <div x-show="confirmDelete" x-cloak class="inline-flex items-center gap-2">
                                    <form method="POST" action="{{ route('admin.navigations.destroy', $item) }}">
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
        {{ $items->links() }}
    </div>
@endif
@endsection
