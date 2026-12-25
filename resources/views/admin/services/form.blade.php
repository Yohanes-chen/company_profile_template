@csrf
@if (isset($service)) @method('put') @endif
<div class="admin-form-grid">
    <label class="form-span">Nama layanan<input name="title" value="{{ old('title', $service->title ?? '') }}" required maxlength="120">@error('title')<span class="field-error">{{ $message }}</span>@enderror</label>
    <label class="form-span">Deskripsi<textarea name="description" rows="5" required maxlength="3000">{{ old('description', $service->description ?? '') }}</textarea>@error('description')<span class="field-error">{{ $message }}</span>@enderror</label>
    <label>Penanda / nomor <span class="optional">(opsional)</span><input name="icon" value="{{ old('icon', $service->icon ?? '') }}" maxlength="40" placeholder="01">@error('icon')<span class="field-error">{{ $message }}</span>@enderror</label>
    <label>Urutan tampil<input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}" min="0" max="9999" required>@error('sort_order')<span class="field-error">{{ $message }}</span>@enderror</label>
    <label class="checkbox-label form-span"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active ?? true))> Tampilkan di website</label>
</div>
<div class="form-actions"><a class="button button-outline" href="{{ route('admin.services.index') }}">Batal</a><button class="button button-dark" type="submit">Simpan layanan <span>↗</span></button></div>
