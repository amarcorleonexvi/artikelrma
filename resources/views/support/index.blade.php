@extends('layouts.app')

@section('title', __('Customer Service') . ' — ArtikelRMA')

@section('content')
<div class="max-w-3xl mx-auto">
    <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-1.5 text-sm font-label font-semibold text-crimson-accent hover:text-crimson-accent-hover mb-6 transition">
        &larr; {{ __('Kembali ke daftar artikel') }}
    </a>

    <div class="bg-dark-surface-container-lowest rounded-2xl border border-dark-outline-variant shadow-sm overflow-hidden"
        x-data="{
            messages: @js($messages->map(fn ($m) => [
                'id' => $m->id,
                'message' => $m->message,
                'sender_name' => $m->sender->name,
                'is_admin' => $m->sender->isAdmin(),
                'time' => $m->created_at->format('H:i'),
            ])),
            poll() {
                fetch('{{ route('support.messages') }}', { headers: { 'Accept': 'application/json' } })
                    .then(r => r.ok ? r.json() : null)
                    .then(data => { if (data && data.messages) this.messages = data.messages; });
            },
            init() {
                setInterval(() => this.poll(), 5000);
            }
        }">
        <header class="px-6 py-5 border-b border-dark-outline-variant flex items-center justify-between gap-4">
            <div class="flex items-center gap-3.5">
                <span class="w-10 h-10 rounded-full bg-dark-primary-container text-dark-on-primary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-lg" aria-hidden="true">support_agent</span>
                </span>
                <div>
                    <h1 class="font-headline text-lg font-bold text-dark-on-surface">{{ __('Customer Service') }}</h1>
                    <p class="text-xs text-dark-muted">Percakapan langsung dengan tim Admin ArtikelRMA</p>
                </div>
            </div>
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-success-container text-on-success-container font-label text-xs font-medium shrink-0">
                <span class="material-symbols-outlined text-sm" aria-hidden="true">check_circle</span>
                Aktif
            </span>
        </header>

        <div class="p-5 sm:p-6 space-y-4 max-h-[28rem] overflow-y-auto bg-dark-surface">
            <template x-if="messages.length === 0">
                <p class="text-sm text-dark-muted text-center py-8">Belum ada percakapan. Tulis pesan di bawah untuk memulai chat dengan Admin.</p>
            </template>

            <template x-for="msg in messages" :key="msg.id">
                <div class="flex" :class="msg.is_admin ? 'justify-start' : 'justify-end'">
                    <div class="max-w-md rounded-2xl px-4 py-3 text-sm shadow-sm"
                        :class="msg.is_admin ? 'bg-dark-surface-container-lowest border border-dark-outline-variant text-dark-on-surface' : 'bg-crimson-primary text-white'">
                        <div class="flex items-center gap-2 text-[11px] mb-1 opacity-85">
                            <span class="font-semibold" x-text="msg.sender_name"></span>
                            <span x-show="msg.is_admin" class="px-1.5 py-0.5 rounded-full bg-dark-primary-container text-dark-on-primary-container font-medium">Admin</span>
                            <span x-text="msg.time"></span>
                        </div>
                        <p class="whitespace-pre-line" x-text="msg.message"></p>
                    </div>
                </div>
            </template>
        </div>

        <form method="POST" action="{{ route('support.store') }}" class="p-4 bg-dark-surface-container-lowest border-t border-dark-outline-variant flex gap-3">
            @csrf
            <input type="text" name="message" required placeholder="Tulis pesan untuk Admin..."
                class="flex-1 rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface placeholder:text-dark-muted px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-crimson-primary hover:bg-crimson-hover text-white text-sm font-label font-semibold transition">
                Kirim
            </button>
        </form>
    </div>
</div>
@endsection
