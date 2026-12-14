@extends('layouts.app')

@section('title', 'Tambah Artikel — Admin ArtikelRMA')

@section('content')
<div class="max-w-3xl mx-auto">
    <a href="{{ route('admin.articles.index') }}" class="inline-flex items-center gap-1.5 text-sm font-label font-semibold text-crimson-accent hover:text-crimson-accent-hover mb-6">
        &larr; Kembali ke daftar artikel
    </a>

    <div class="bg-dark-surface-container-lowest rounded-2xl border border-dark-outline-variant p-6 sm:p-8 shadow-sm">
        <h1 class="font-headline text-2xl font-bold text-dark-on-surface mb-6">Tambah Artikel Baru</h1>

        <form method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data" class="space-y-5">
            @csrf

            <div>
                <label for="title" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Judul Artikel</label>
                <input id="title" type="text" name="title" value="{{ old('title') }}" required autofocus
                    class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
                @error('title')
                    <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="category" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Kategori / Genre</label>
                <select id="category" name="category" required
                    class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
                    @foreach ($categories as $catName => $catDesc)
                        <option value="{{ $catName }}" @selected(old('category') === $catName)>{{ $catName }} &mdash; {{ $catDesc }}</option>
                    @endforeach
                </select>
                @error('category')
                    <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
                @enderror
            </div>

            <div x-data="{ preview: null }">
                <label for="image" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Gambar Sampul (Opsional)</label>
                <input id="image" type="file" name="image" accept="image/png,image/jpeg,image/webp"
                    @change="const file = $event.target.files[0]; preview = file ? URL.createObjectURL(file) : null"
                    class="block w-full text-sm text-dark-on-surface-variant file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-dark-primary-container file:text-dark-on-primary-container hover:file:opacity-90">
                <p class="mt-1 text-xs text-dark-muted">Format: JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                @error('image')
                    <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
                @enderror
                <template x-if="preview">
                    <img :src="preview" alt="Preview gambar" class="mt-3 max-h-56 rounded-xl border border-dark-outline-variant object-cover">
                </template>
            </div>

            <div>
                <label for="content" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Konten Artikel</label>
                <textarea id="content" name="content" rows="10" required
                    class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">{{ old('content') }}</textarea>
                @error('content')
                    <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.articles.index') }}" class="px-4 py-2 rounded-xl border border-dark-outline-variant text-dark-on-surface text-sm font-label font-medium hover:bg-dark-surface-container">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 rounded-xl bg-crimson-primary hover:bg-crimson-hover text-white text-sm font-label font-semibold transition shadow-sm">
                    Simpan Artikel
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
