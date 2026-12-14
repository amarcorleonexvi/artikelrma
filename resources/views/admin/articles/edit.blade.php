@extends('layouts.app')

@section('title', 'Edit Artikel — Admin ArtikelRMA')

@section('content')
<div class="max-w-3xl mx-auto">
    <a href="{{ route('admin.articles.index') }}" class="inline-flex items-center gap-1.5 text-sm font-label font-semibold text-crimson-accent hover:text-crimson-accent-hover mb-6">
        &larr; Kembali ke daftar artikel
    </a>

    <div class="bg-dark-surface-container-lowest rounded-2xl border border-dark-outline-variant p-6 sm:p-8 shadow-sm">
        <h1 class="font-headline text-2xl font-bold text-dark-on-surface mb-6">Edit Artikel</h1>

        <form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <div>
                <label for="title" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Judul Artikel</label>
                <input id="title" type="text" name="title" value="{{ old('title', $article->title) }}" required autofocus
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
                        <option value="{{ $catName }}" @selected(old('category', $article->category) === $catName)>{{ $catName }} &mdash; {{ $catDesc }}</option>
                    @endforeach
                </select>
                @error('category')
                    <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
                @enderror
            </div>

            <div x-data="{ preview: null }">
                <label for="image" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Gambar Sampul (Opsional)</label>
                @if ($article->imageUrl())
                    <div class="mb-3 space-y-2" x-show="!preview">
                        <img src="{{ $article->imageUrl() }}" alt="{{ $article->title }}" class="max-h-56 rounded-xl border border-dark-outline-variant object-cover">
                        <label class="inline-flex items-center gap-2 text-xs text-crimson-accent font-medium">
                            <input type="checkbox" name="remove_image" value="1" class="rounded border-dark-outline-variant bg-dark-surface-container-low text-crimson-primary focus:ring-crimson-accent">
                            <span>Hapus gambar saat ini</span>
                        </label>
                    </div>
                @endif
                <input id="image" type="file" name="image" accept="image/png,image/jpeg,image/webp"
                    @change="const file = $event.target.files[0]; preview = file ? URL.createObjectURL(file) : null"
                    class="block w-full text-sm text-dark-on-surface-variant file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-dark-primary-container file:text-dark-on-primary-container hover:file:opacity-90">
                <p class="mt-1 text-xs text-dark-muted">Format: JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                @error('image')
                    <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
                @enderror
                <template x-if="preview">
                    <img :src="preview" alt="Preview gambar baru" class="mt-3 max-h-56 rounded-xl border border-dark-outline-variant object-cover">
                </template>
            </div>

            <div>
                <label for="content" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Konten Artikel</label>
                <textarea id="content" name="content" rows="10" required
                    class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">{{ old('content', $article->content) }}</textarea>
                @error('content')
                    <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.articles.index') }}" class="px-4 py-2 rounded-xl border border-dark-outline-variant text-dark-on-surface text-sm font-label font-medium hover:bg-dark-surface-container">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 rounded-xl bg-crimson-primary hover:bg-crimson-hover text-white text-sm font-label font-semibold transition shadow-sm">
                    Perbarui Artikel
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
