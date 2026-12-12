@extends('layouts.app')

@section('title', 'Pengaturan Profil — ArtikelRMA')

@section('content')
<div class="max-w-3xl mx-auto space-y-8">
    <div>
        <h1 class="font-headline text-2xl sm:text-3xl font-bold text-dark-on-surface">Pengaturan Profil</h1>
        <p class="text-sm text-dark-muted mt-1">Kelola foto profil, informasi akun, dan kata sandi Anda.</p>
    </div>

    <!-- Informasi Profil & Foto Profil -->
    <div class="bg-dark-surface-container-lowest rounded-2xl border border-dark-outline-variant p-6 sm:p-8 shadow-sm">
        <h2 class="font-headline text-lg font-bold text-dark-on-surface mb-5">Informasi Profil</h2>

        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-5" x-data="{ preview: null }">
            @csrf
            @method('PUT')

            <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                <div class="shrink-0">
                    <template x-if="preview">
                        <img :src="preview" alt="Preview foto profil" class="w-20 h-20 rounded-full object-cover border border-dark-outline-variant">
                    </template>
                    <div x-show="!preview">
                        @if ($user->avatarUrl())
                            <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="w-20 h-20 rounded-full object-cover border border-dark-outline-variant">
                        @else
                            <div class="w-20 h-20 rounded-full bg-dark-primary-container text-dark-on-primary-container font-bold text-2xl flex items-center justify-center border border-dark-outline-variant">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                </div>

                <div class="space-y-2 flex-1">
                    <label for="avatar" class="block text-sm font-label font-medium text-dark-on-surface">Foto Profil</label>
                    <input id="avatar" type="file" name="avatar" accept="image/png,image/jpeg,image/webp"
                        @change="const file = $event.target.files[0]; preview = file ? URL.createObjectURL(file) : null"
                        class="block w-full text-sm text-dark-on-surface-variant file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-dark-primary-container file:text-dark-on-primary-container hover:file:opacity-90">
                    <p class="text-xs text-dark-muted">Format: JPG, PNG, atau WEBP. Maksimal 2 MB.</p>
                    @error('avatar')
                        <p class="text-xs text-crimson-accent">{{ $message }}</p>
                    @enderror

                    @if ($user->avatarUrl())
                        <label class="inline-flex items-center gap-2 text-xs text-crimson-accent font-medium pt-1">
                            <input type="checkbox" name="remove_avatar" value="1" class="rounded border-dark-outline-variant bg-dark-surface-container-low text-crimson-primary focus:ring-crimson-accent">
                            <span>Hapus foto profil saat ini</span>
                        </label>
                    @endif
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 pt-2">
                <div>
                    <label for="name" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                        class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
                    @error('name')
                        <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                        class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
                    @error('email')
                        <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex items-center justify-between pt-2">
                <span class="text-xs text-dark-muted">
                    Peran akun: <strong class="uppercase px-2 py-0.5 rounded-full bg-dark-primary-container text-dark-on-primary-container">{{ $user->role }}</strong>
                </span>
                <button type="submit" class="px-5 py-2 rounded-xl bg-crimson-primary hover:bg-crimson-hover text-white text-sm font-label font-semibold transition shadow-sm">
                    Simpan Profil
                </button>
            </div>
        </form>
    </div>

    <!-- Ubah Kata Sandi -->
    <div class="bg-dark-surface-container-lowest rounded-2xl border border-dark-outline-variant p-6 sm:p-8 shadow-sm">
        <h2 class="font-headline text-lg font-bold text-dark-on-surface mb-1">Ubah Kata Sandi</h2>
        <p class="text-sm text-dark-muted mb-5">Pastikan kata sandi baru minimal 8 karakter.</p>

        <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="current_password" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Kata Sandi Saat Ini</label>
                <input id="current_password" type="password" name="current_password" required
                    class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
                @error('current_password')
                    <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="password" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Kata Sandi Baru</label>
                    <input id="password" type="password" name="password" required
                        class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
                    @error('password')
                        <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Konfirmasi Kata Sandi Baru</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required
                        class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
                </div>
            </div>

            <div class="flex justify-end pt-2">
                <button type="submit" class="px-5 py-2 rounded-xl bg-dark-surface-container hover:bg-dark-surface-container-high border border-dark-outline-variant text-dark-on-surface text-sm font-label font-semibold transition shadow-sm">
                    Perbarui Kata Sandi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
