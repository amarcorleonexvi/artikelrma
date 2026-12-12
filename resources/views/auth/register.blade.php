@extends('layouts.app')

@section('title', 'Daftar — ArtikelRMA')

@section('content')
<div class="max-w-md mx-auto bg-dark-surface-container-lowest rounded-2xl border border-dark-outline-variant shadow-sm p-6 sm:p-8">
    <div class="text-center mb-6">
        <h1 class="font-headline text-2xl font-bold text-dark-on-surface mb-1">Buat Akun Baru</h1>
        <p class="text-sm text-dark-on-surface-variant">Daftar sebagai pembaca untuk berdiskusi di artikel.</p>
    </div>

    <form method="POST" action="{{ route('register.store') }}" autocomplete="off" data-reset-on-back="true" @if ($errors->any()) data-has-validation-errors="true" @endif class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="off"
                class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface placeholder:text-dark-muted px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
            @error('name')
                <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="email" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="off"
                class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface placeholder:text-dark-muted px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
            @error('email')
                <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Kata Sandi</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface placeholder:text-dark-muted px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
            @error('password')
                <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Konfirmasi Kata Sandi</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface placeholder:text-dark-muted px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
        </div>

        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-crimson-primary hover:bg-crimson-hover text-white font-label font-semibold text-sm transition shadow-sm">
            Daftar
        </button>
    </form>

    <p class="mt-6 pt-5 border-t border-dark-outline-variant text-center text-sm text-dark-on-surface-variant">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="text-crimson-accent hover:text-crimson-accent-hover hover:underline font-semibold">Masuk di sini</a>
    </p>
</div>
@endsection
