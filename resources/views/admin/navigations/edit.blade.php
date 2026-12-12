@extends('layouts.app')

@section('title', 'Edit Menu Navigasi — Admin ArtikelRMA')

@section('content')
<div class="max-w-2xl mx-auto">
    <a href="{{ route('admin.navigations.index') }}" class="inline-flex items-center gap-1.5 text-sm font-label font-semibold text-crimson-accent hover:text-crimson-accent-hover mb-6">
        &larr; Kembali ke daftar navigasi
    </a>

    <div class="bg-dark-surface-container-lowest rounded-2xl border border-dark-outline-variant p-6 sm:p-8 shadow-sm">
        <h1 class="font-headline text-2xl font-bold text-dark-on-surface mb-6">Edit Menu Navigasi</h1>

        <form method="POST" action="{{ route('admin.navigations.update', $item) }}" class="space-y-5">
            @csrf
            @method('PUT')
            @include('admin.navigations._form')

            <div class="flex items-center justify-end gap-3 pt-2">
                <a href="{{ route('admin.navigations.index') }}" class="px-4 py-2 rounded-xl border border-dark-outline-variant text-dark-on-surface text-sm font-label font-medium hover:bg-dark-surface-container">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 rounded-xl bg-crimson-primary hover:bg-crimson-hover text-white text-sm font-label font-semibold transition shadow-sm">
                    Perbarui Menu
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
