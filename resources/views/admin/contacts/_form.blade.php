<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="label" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Label Kontak</label>
        <input id="label" type="text" name="label" value="{{ old('label', $contact->label ?? '') }}" required placeholder="Contoh: Instagram, Email, WhatsApp"
            class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
        @error('label')
            <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="type" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Tipe</label>
        <select id="type" name="type" required
            class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
            @foreach ($types as $key => $label)
                <option value="{{ $key }}" @selected(old('type', $contact->type ?? 'email') === $key)>{{ $label }}</option>
            @endforeach
        </select>
        @error('type')
            <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
        @enderror
    </div>
</div>

<div>
    <label for="value" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Teks / Nilai yang Ditampilkan</label>
    <input id="value" type="text" name="value" value="{{ old('value', $contact->value ?? '') }}" required placeholder="Contoh: @artikelrma atau halo@artikelrma.test"
        class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
    @error('value')
        <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
    @enderror
</div>

<div class="grid gap-5 sm:grid-cols-2">
    <div>
        <label for="url" class="block text-sm font-label font-medium text-dark-on-surface mb-1">URL / Tautan (Opsional)</label>
        <input id="url" type="text" name="url" value="{{ old('url', $contact->url ?? '') }}" placeholder="https://instagram.com/... atau mailto:..."
            class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
        @error('url')
            <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="sort_order" class="block text-sm font-label font-medium text-dark-on-surface mb-1">Urutan Tampil</label>
        <input id="sort_order" type="number" name="sort_order" min="0" value="{{ old('sort_order', $contact->sort_order ?? 0) }}"
            class="w-full rounded-xl border border-dark-outline-variant bg-dark-surface-container-low text-dark-on-surface px-3.5 py-2.5 text-sm focus:border-crimson-primary focus:ring-2 focus:ring-crimson-accent outline-none">
        @error('sort_order')
            <p class="mt-1 text-xs text-crimson-accent">{{ $message }}</p>
        @enderror
    </div>
</div>

<label class="inline-flex items-center gap-2 text-sm text-dark-on-surface-variant">
    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $contact->is_active ?? true))
        class="rounded border-dark-outline-variant bg-dark-surface-container-low text-crimson-primary focus:ring-crimson-accent">
    <span>Tampilkan kontak ini di footer</span>
</label>
