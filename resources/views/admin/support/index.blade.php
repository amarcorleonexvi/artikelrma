@extends('layouts.app')

@section('title', 'Customer Service Inbox — Admin ArtikelRMA')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
    <div>
        <h1 class="font-headline text-2xl sm:text-3xl font-bold text-dark-on-surface">Inbox Customer Service</h1>
        <p class="text-sm text-dark-on-surface-variant mt-0.5">Kelola dan balas pesan bantuan dari pengguna.</p>
    </div>

    <a href="{{ route('admin.articles.index') }}" class="px-4 py-2 rounded-xl border border-dark-outline-variant bg-dark-surface-container-lowest text-dark-on-surface text-sm font-label font-medium hover:bg-dark-surface-container transition self-start">
        &larr; Kelola Artikel
    </a>
</div>

@if ($threads->isEmpty())
    <div class="bg-dark-surface-container-lowest rounded-2xl border border-dark-outline-variant p-10 text-center">
        <p class="text-dark-on-surface-variant font-medium">Belum ada pesan Customer Service dari pengguna.</p>
    </div>
@else
    <div class="bg-dark-surface-container-lowest rounded-2xl border border-dark-outline-variant shadow-sm divide-y divide-dark-outline-variant overflow-hidden">
        @foreach ($threads as $customer)
            @php($latest = $customer->supportMessages->first())
            <a href="{{ route('admin.support.show', $customer) }}" class="flex items-center justify-between gap-4 p-5 hover:bg-dark-surface-container-low transition">
                <div class="min-w-0">
                    <div class="flex items-center gap-2">
                        <span class="font-semibold text-dark-on-surface">{{ $customer->name }}</span>
                        <span class="text-xs text-dark-muted">{{ $customer->email }}</span>
                        @if ($customer->unread_count > 0)
                            <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-danger-container text-on-danger-container">
                                {{ $customer->unread_count }} baru
                            </span>
                        @endif
                    </div>
                    @if ($latest)
                        <p class="text-sm text-dark-on-surface-variant truncate mt-1">{{ $latest->message }}</p>
                    @endif
                </div>

                <div class="shrink-0 text-right">
                    @if ($latest)
                        <div class="text-xs text-dark-muted">{{ $latest->created_at->diffForHumans() }}</div>
                    @endif
                    <span class="inline-block mt-1 text-xs font-semibold text-crimson-accent">Buka Chat &rarr;</span>
                </div>
            </a>
        @endforeach
    </div>
@endif
@endsection
