<div class="hero-image-editor">
    <div @class(['hero-frame', 'hero-frame-object' => $imageUrl === '']) @if ($imageUrl !== '') style="background-image: url('{{ $imageUrl }}')" @endif>
        @if ($imageUrl === '')
            <img src="{{ asset("images/hero-objects/{$currentObject}.webp") }}" alt="">
        @endif
        <button type="button" class="hero-image-edit-trigger" wire:click="openPicker" aria-label="Klik untuk mengatur gambar atau objek 3D hero">
            <span>{{ $imageUrl === '' ? 'Ganti objek 3D atau pasang gambar' : 'Ganti atau hapus gambar' }}</span>
        </button>
    </div>

    @if ($saved && ! $showPicker)
        <p class="hero-image-saved" role="status">{{ $savedMessage }}</p>
    @endif

    @if ($showPicker)
        <div class="hero-image-dialog-backdrop" wire:click.self="closePicker" wire:keydown.escape.window="closePicker">
            <section class="hero-image-dialog" role="dialog" aria-modal="true" aria-labelledby="hero-image-dialog-title">
                <button type="button" class="hero-image-dialog-close" wire:click="closePicker" aria-label="Tutup">×</button>
                <h2 id="hero-image-dialog-title">Tampilan hero</h2>

                @if ($saved)
                    <p class="hero-image-saved" role="status">{{ $savedMessage }}</p>
                @endif

                @if ($photo && ! $errors->has('photo'))
                    <img class="hero-image-preview" src="{{ $photo->temporaryUrl() }}" alt="Pratinjau gambar hero">
                @elseif ($imageUrl !== '')
                    <div class="hero-image-current">
                        <img class="hero-image-preview" src="{{ $imageUrl }}" alt="Gambar hero saat ini">
                        <button type="button" class="hero-image-remove" wire:click="removeImage" wire:confirm="Hapus gambar hero? File yang diunggah ikut terhapus dan objek 3D akan tampil sebagai gantinya." wire:loading.attr="disabled">Hapus gambar</button>
                    </div>
                @else
                    <fieldset class="hero-object-options">
                        <legend>Objek 3D</legend>
                        @foreach (\App\Models\CompanySetting::HERO_OBJECTS as $object => $label)
                            <label wire:key="hero-object-{{ $object }}">
                                <input type="radio" name="hero-object" value="{{ $object }}" wire:model="selectedObject">
                                <img src="{{ asset("images/hero-objects/{$object}.webp") }}" alt="">
                                <span>{{ $label }}</span>
                            </label>
                        @endforeach
                    </fieldset>
                    @error('selectedObject')<p class="hero-image-error" role="alert">{{ $message }}</p>@enderror
                @endif

                <label class="hero-image-file-label">
                    {{ $imageUrl === '' ? 'Atau pakai gambar sendiri' : 'Ganti dengan gambar lain' }}
                    <input type="file" wire:model="photo" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
                    <span class="hero-image-guidance">JPG, PNG, atau WebP, maksimal 5 MB. Disarankan 1600 × 1200 px, minimal 800 × 500 px.</span>
                </label>
                @error('photo')<p class="hero-image-error" role="alert">{{ $message }}</p>@enderror
                <p class="hero-image-uploading" wire:loading wire:target="photo">Mengunggah dan memeriksa gambar...</p>

                <div class="hero-image-dialog-actions">
                    <button type="button" class="button button-outline" wire:click="closePicker" wire:loading.attr="disabled">Batal</button>
                    @if ($imageUrl === '' && ! $photo)
                        <button type="button" class="button button-dark" wire:click="saveObject" wire:loading.attr="disabled">Simpan objek</button>
                    @else
                        <button type="button" class="button button-dark" wire:click="save" wire:loading.attr="disabled" @disabled(! $photo || $errors->has('photo'))>Simpan gambar</button>
                    @endif
                </div>
            </section>
        </div>
    @endif
</div>
