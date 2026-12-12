@extends('layouts.app')

@section('title', 'Masuk — ArtikelRMA')

@section('content')
<div class="max-w-md mx-auto bg-dark-surface-container-lowest rounded-2xl border border-dark-outline-variant shadow-sm p-6 sm:p-8">
    <div class="text-center mb-6">
        <h1 class="font-headline text-2xl font-bold text-dark-on-surface mb-1">Masuk ke ArtikelRMA</h1>
        <p class="text-sm text-dark-on-surface-variant">Masuk untuk berkomentar, mengelola profil, atau menghubungi Customer Service.</p>
    </div>

    <form method="POST" action="{{ route('login.attempt') }}" autocomplete="off" data-reset-on-back="true" @if ($errors->any()) data-has-validation-errors="true" @endif class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="off"
                class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface placeholder:text-dark-muted px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
            @error('email')
                <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
            @enderror
        </div>

        <div x-data="{ showPw: false }">
            <label for="password" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Kata Sandi</label>
            <div class="relative flex items-center">
                <input id="password" :type="showPw ? 'text' : 'password'" name="password" required autocomplete="new-password"
                    class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface placeholder:text-dark-muted pl-3.5 pr-11 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
                <button type="button" @click="showPw = !showPw" aria-label="Tampilkan kata sandi"
                    class="absolute right-2.5 p-1 text-dark-muted hover:text-dark-on-surface">
                    <span class="material-symbols-outlined text-lg" x-text="showPw ? 'visibility_off' : 'visibility'" aria-hidden="true"></span>
                </button>
            </div>
            @error('password')
                <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
            @enderror
        </div>

        <label class="inline-flex items-center gap-2 text-sm text-dark-on-surface-variant">
            <input type="checkbox" name="remember" class="rounded border-dark-outline-variant bg-dark-surface-container-low text-crimson-primary focus:ring-crimson-accent">
            <span>Ingat saya</span>
        </label>

        <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-crimson-primary hover:bg-crimson-hover text-white font-label font-semibold text-sm transition shadow-sm">
            Masuk
        </button>
    </form>

    <p class="mt-6 pt-5 border-t border-dark-outline-variant text-center text-sm text-dark-on-surface-variant">
        Belum punya akun?
        <a href="{{ route('register') }}" class="text-crimson-accent hover:text-crimson-accent-hover hover:underline font-semibold">Daftar sekarang</a>
    </p>
</div>
@endsection
