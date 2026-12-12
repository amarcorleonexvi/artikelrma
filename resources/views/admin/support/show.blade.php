@extends('layouts.app')

@section('title', 'Chat ' . $customer->name . ' — Admin ArtikelRMA')

@section('content')
<div class="max-w-3xl mx-auto">
    <a href="{{ route('admin.support.index') }}" class="inline-flex items-center gap-1.5 text-sm font-label font-semibold text-crimson-accent hover:text-crimson-accent-hover mb-6">
        &larr; Kembali ke Inbox CS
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
                fetch('{{ route('admin.support.messages', $customer) }}', { headers: { 'Accept': 'application/json' } })
                    .then(r => r.ok ? r.json() : null)
                    .then(data => { if (data && data.messages) this.messages = data.messages; });
            },
            init() {
                setInterval(() => this.poll(), 5000);
            }
        }">
        <header class="px-6 py-5 border-b border-dark-outline-variant flex items-center justify-between gap-4">
            <div>
                <h1 class="font-headline text-lg font-bold text-dark-on-surface">Chat dengan {{ $customer->name }}</h1>
                <p class="text-xs text-dark-muted">{{ $customer->email }}</p>
            </div>
        </header>

        <div class="p-5 sm:p-6 space-y-4 max-h-[28rem] overflow-y-auto bg-dark-surface">
            <template x-for="msg in messages" :key="msg.id">
                <div class="flex" :class="msg.is_admin ? 'justify-end' : 'justify-start'">
                    <div class="max-w-md rounded-2xl px-4 py-3 text-sm shadow-sm"
                        :class="msg.is_admin ? 'bg-crimson-primary text-white' : 'bg-dark-surface-container-lowest border border-dark-outline-variant text-dark-on-surface'">
                        <div class="flex items-center gap-2 text-[11px] mb-1 opacity-85">
                            <span class="font-semibold" x-text="msg.sender_name"></span>
                            <span x-text="msg.time"></span>
                        </div>
                        <p class="whitespace-pre-line" x-text="msg.message"></p>
                    </div>
                </div>
            </template>
        </div>

        <form method="POST" action="{{ route('admin.support.store', $customer) }}" class="p-4 bg-dark-surface-container-lowest border-t border-dark-outline-variant flex gap-3">
            @csrf
            <input type="text" name="message" required placeholder="Tulis balasan untuk {{ $customer->name }}..."
                class="flex-1 rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface placeholder:text-dark-muted px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-crimson-primary hover:bg-crimson-hover text-white text-sm font-label font-semibold transition">
                Balas
            </button>
        </form>
    </div>
</div>
@endsection
