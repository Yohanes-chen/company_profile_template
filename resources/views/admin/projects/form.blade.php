@csrf
@if (isset($project)) @method('put') @endif
<div class="admin-form-grid">
    <label class="form-span">Nama proyek<input name="title" value="{{ old('title', $project->title ?? '') }}" required maxlength="160">@error('title')<span class="field-error">{{ $message }}</span>@enderror</label>
    <label>Kategori<input name="category" value="{{ old('category', $project->category ?? '') }}" maxlength="120">@error('category')<span class="field-error">{{ $message }}</span>@enderror</label>
    <label>Urutan tampil<input type="number" name="sort_order" value="{{ old('sort_order', $project->sort_order ?? 0) }}" min="0" max="9999" required>@error('sort_order')<span class="field-error">{{ $message }}</span>@enderror</label>
    <label class="form-span">Deskripsi<textarea name="description" rows="5" required maxlength="3000">{{ old('description', $project->description ?? '') }}</textarea>@error('description')<span class="field-error">{{ $message }}</span>@enderror</label>
    <label class="form-span">Gambar proyek <span class="optional">(opsional, JPG/PNG/WebP, maks. 5 MB; tanpa file baru, gambar lama tetap digunakan)</span><input type="file" name="image" accept="image/jpeg,image/png,image/webp">@if (isset($project) && $project->image_url)<img class="admin-image-preview" src="{{ $project->image_url }}" alt="Gambar proyek saat ini">@endif @error('image')<span class="field-error">{{ $message }}</span>@enderror</label>
    <label class="form-span">URL proyek <span class="optional">(opsional)</span><input type="url" name="project_url" value="{{ old('project_url', $project->project_url ?? '') }}" maxlength="2048" placeholder="https://...">@error('project_url')<span class="field-error">{{ $message }}</span>@enderror</label>
    <label class="checkbox-label form-span"><input type="hidden" name="is_active" value="0"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $project->is_active ?? true))> Tampilkan di website</label>
</div>
<div class="form-actions"><a class="button button-outline" href="{{ route('admin.projects.index') }}">Batal</a><button class="button button-dark" type="submit">Simpan proyek <span>↗</span></button></div>
