<span class="inline-editor" @if ($editing) data-editing @endif>
    @if ($editing)
        <span class="inline-editor-form">
            @if ($multiline)
                <textarea wire:model="draft" rows="3" autofocus aria-label="Ubah konten">{{ $draft }}</textarea>
            @else
                <input wire:model="draft" type="{{ $field === 'email' ? 'email' : 'text' }}" autofocus aria-label="Ubah konten">
            @endif
            @error('draft')<span class="inline-editor-error">{{ $message }}</span>@enderror
            <span class="inline-editor-actions">
                <button type="button" wire:click="save" wire:loading.attr="disabled">Simpan</button>
                <button type="button" wire:click="cancel" wire:loading.attr="disabled">Batal</button>
            </span>
        </span>
    @else
        <button type="button" class="inline-editor-trigger" wire:click="startEditing" title="Klik untuk mengedit konten">
            <span class="inline-editor-value">{{ $value !== '' ? $value : 'Klik untuk menambahkan konten' }}</span>
            @if ($saved)<span class="inline-editor-saved">Tersimpan</span>@endif
        </button>
    @endif
</span>
