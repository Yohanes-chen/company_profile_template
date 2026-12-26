@csrf
@if (isset($service)) @method('put') @endif
<div class="admin-form-grid">
    <label class="form-span">Nama layanan<input name="title" value="{{ old('title', $service->title ?? '') }}" required maxlength="120">@error('title')<span class="field-error">{{ $message }}</span>@enderror</label>
    <label class="form-span">Deskripsi<textarea name="description" rows="5" required maxlength="3000">{{ old('description', $service->description ?? '') }}</textarea>@error('description')<span class="field-error">{{ $message }}</span>@enderror</label>
    <label>Penanda / nomor <span class="optional">(opsional)</span><input name="icon" value="{{ old('icon', $service->icon ?? '') }}" maxlength="40" placeholder="01">@error('icon')<span class="field-error">{{ $message }}</span>@enderror</label>
    <label>Urutan tampil<input type="number" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}" min="0" max="9999" required>@error('sort_order')<span class="field-error">{{ $message }}</span>@enderror</label>
    <fieldset class="form-span illustration-options">
        <legend>Ilustrasi <span class="optional">(opsional, tampil di kartu layanan)</span></legend>
        @php($selectedIllustration = old('illustration', $service->illustration ?? ''))
        <label><input type="radio" name="illustration" value="" @checked($selectedIllustration === '' || $selectedIllustration === null)><span class="illustration-none" aria-hidden="true"></span><span>Tanpa ilustrasi</span></label>
        @foreach (\App\Models\Service::ILLUSTRATIONS as $illustration => $label)
            <label><input type="radio" name="illustration" value="{{ $illustration }}" @checked($selectedIllustration === $illustration)><span data-illustration="{{ $illustration }}" aria-hidden="true"></span><span>{{ $label }}</span></label>
        @endforeach
        @error('illustration')<span class="field-error">{{ $message }}</span>@enderror
    </fieldset>
    <label class="checkbox-label form-span"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service->is_active ?? true))> Tampilkan di website</label>
</div>
<div class="form-actions"><a class="button button-outline" href="{{ route('admin.services.index') }}">Batal</a><button class="button button-dark" type="submit">Simpan layanan <span>↗</span></button></div>
<script type="module" src="{{ asset('js/service-illustrations.js') }}"></script>
