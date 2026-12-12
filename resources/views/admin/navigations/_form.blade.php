<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="label" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Label Menu</label>
        <input id="label" type="text" name="label" value="{{ old('label', $item->label ?? '') }}" required placeholder="Contoh: Tentang, Panduan"
            class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
        @error('label')
            <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="sort_order" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Urutan Tampil</label>
        <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $item->sort_order ?? 0) }}"
            class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
        @error('sort_order')
            <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
        @enderror
    </div>
</div>

<div>
    <label for="url" class="block text-sm font-label font-medium text-dark-on-surface mb-1">URL Tujuan</label>
    <input id="url" type="text" name="url" value="{{ old('url', $item->url ?? '') }}" required placeholder="Contoh: /articles/tentang-kami atau https://..."
        class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
    @error('url')
        <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
    @enderror
</div>

<div class="flex flex-col sm:flex-row gap-4">
    <label class="inline-flex items-center gap-2 text-sm text-dark-on-surface-variant">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $item->is_active ?? true))
            class="rounded border-dark-outline-variant bg-dark-surface-container-low text-crimson-primary focus:ring-crimson-accent">
        <span>Aktifkan di navbar</span>
    </label>

    <label class="inline-flex items-center gap-2 text-sm text-dark-on-surface-variant">
        <input type="checkbox" name="open_in_new_tab" value="1" @checked(old('open_in_new_tab', $item->open_in_new_tab ?? false))
            class="rounded border-dark-outline-variant bg-dark-surface-container-low text-crimson-primary focus:ring-crimson-accent">
        <span>Buka di tab baru</span>
    </label>
</div>
