<div class="hero-image-editor">
    <div class="hero-visual" @if ($imageUrl !== '') style="background-image: linear-gradient(135deg, rgba(20, 42, 38, .08), rgba(20, 42, 38, .28)), url('{{ $imageUrl }}')" @endif>
        <div class="hero-visual-top">
            <span>@livewire('admin.inline-editor', ['recordType' => 'content', 'field' => 'hero.visual_idea', 'value' => $staticContent['hero.visual_idea'] ?? 'IDEA'], key('public-text-hero-visual-idea'))</span>
            <span>—</span>
            <span>@livewire('admin.inline-editor', ['recordType' => 'content', 'field' => 'hero.visual_impact', 'value' => $staticContent['hero.visual_impact'] ?? 'IMPACT'], key('public-text-hero-visual-impact'))</span>
        </div>
        <div class="hero-orbit orbit-one"></div>
        <div class="hero-orbit orbit-two"></div>
        <div class="hero-visual-bottom">
            <span class="hero-symbol">✳</span>
            <span>@livewire('admin.inline-editor', ['recordType' => 'content', 'field' => 'hero.visual_caption', 'value' => $staticContent['hero.visual_caption'] ?? "Berpikir lebih jauh.\nMenciptakan lebih baik."], key('public-text-hero-visual-caption'))</span>
        </div>
        <span class="hero-visual-index">@livewire('admin.inline-editor', ['recordType' => 'content', 'field' => 'hero.visual_index', 'value' => $staticContent['hero.visual_index'] ?? '01 / 04'], key('public-text-hero-visual-index'))</span>
        <button type="button" class="hero-image-edit-trigger" wire:click="openPicker" aria-label="Klik untuk memilih atau mengganti gambar hero">
            <span>{{ $imageUrl === '' ? 'Pilih gambar hero' : 'Klik untuk mengganti gambar' }}</span>
        </button>
    </div>

    @if ($saved)
        <p class="hero-image-saved" role="status">Gambar hero berhasil disimpan.</p>
    @endif

    @if ($showPicker)
        <div class="hero-image-dialog-backdrop" wire:click.self="closePicker">
            <section class="hero-image-dialog" role="dialog" aria-modal="true" aria-labelledby="hero-image-dialog-title">
                <button type="button" class="hero-image-dialog-close" wire:click="closePicker" aria-label="Tutup">×</button>
                <p class="eyebrow">LIVE EDIT WEBSITE</p>
                <h2 id="hero-image-dialog-title">Ganti gambar hero</h2>
                <p class="hero-image-guidance">
                    Rekomendasi: <strong>1600 × 1200 px</strong> (rasio 4:3). Minimal 800 × 500 px, maksimal 6000 × 6000 px.
                    Format JPG, PNG, atau WebP; ukuran file maksimal 5 MB. Gambar akan dipotong otomatis agar sesuai area.
                </p>
                @if ($photo && ! $errors->has('photo'))
                    <img class="hero-image-preview" src="{{ $photo->temporaryUrl() }}" alt="Pratinjau gambar hero">
                @endif
                <label class="hero-image-file-label">
                    Pilih file gambar
                    <input type="file" wire:model="photo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                </label>
                @error('photo')<p class="hero-image-error" role="alert">{{ $message }}</p>@enderror
                <p class="hero-image-uploading" wire:loading wire:target="photo">Mengunggah dan memeriksa gambar...</p>
                <div class="hero-image-dialog-actions">
                    <button type="button" class="button button-outline" wire:click="closePicker" wire:loading.attr="disabled">Batal</button>
                    <button type="button" class="button button-dark" wire:click="save" wire:loading.attr="disabled" @disabled(! $photo || $errors->has('photo'))>
                        Simpan gambar <span aria-hidden="true">↗</span>
                    </button>
                </div>
            </section>
        </div>
    @endif
</div>
