@extends('layouts.admin', ['title' => 'Pengaturan perusahaan'])

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">KONTEN WEBSITE</p><h1>Pengaturan perusahaan</h1><p>Informasi ini akan tampil di halaman utama.</p></div>
    </div>
    <form action="{{ route('admin.settings.update') }}" method="post" enctype="multipart/form-data" class="admin-panel admin-form settings-form">
        @csrf
        @method('put')
        <div class="form-section-heading"><h2>Identitas perusahaan</h2><p>Nama, ringkasan, dan informasi kontak.</p></div>
        <div class="admin-form-grid">
            <label>Nama perusahaan<input name="company_name" value="{{ old('company_name', $settings->company_name) }}" required maxlength="120">@error('company_name')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label>Tagline<input name="tagline" value="{{ old('tagline', $settings->tagline) }}" maxlength="180">@error('tagline')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label class="form-span">Tentang perusahaan<textarea name="about" rows="5" maxlength="5000">{{ old('about', $settings->about) }}</textarea>@error('about')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label>Email<input type="email" name="email" value="{{ old('email', $settings->email) }}" maxlength="255">@error('email')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label>Nomor telepon<input name="phone" value="{{ old('phone', $settings->phone) }}" maxlength="40">@error('phone')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label class="form-span">Alamat<textarea name="address" rows="2" maxlength="500">{{ old('address', $settings->address) }}</textarea>@error('address')<span class="field-error">{{ $message }}</span>@enderror</label>
        </div>
        <div class="form-section-heading"><h2>Tombol WhatsApp</h2><p>Tombol chat muncul di website setelah nomornya diisi.</p></div>
        <div class="admin-form-grid">
            <label class="form-span">Nomor WhatsApp <span class="optional">(diawali 0 untuk Indonesia, atau kode negara; kosongkan untuk menyembunyikan tombol)</span><input type="tel" name="whatsapp_number" value="{{ old('whatsapp_number', $settings->whatsapp_number ? '+'.$settings->whatsapp_number : '') }}" maxlength="40" placeholder="0812 3456 7890">@error('whatsapp_number')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label class="form-span">Pesan pembuka <span class="optional">(opsional, otomatis terisi di chat pengunjung)</span><textarea name="whatsapp_message" rows="2" maxlength="300" placeholder="Halo {{ $settings->company_name }}, saya ingin bertanya tentang layanan Anda.">{{ old('whatsapp_message', $settings->whatsapp_message) }}</textarea>@error('whatsapp_message')<span class="field-error">{{ $message }}</span>@enderror</label>
        </div>
        <div class="form-section-heading"><h2>Bagian hero</h2><p>Konten pembuka yang tampil di bagian teratas website.</p></div>
        <div class="admin-form-grid">
            <label class="form-span">Judul utama<input name="hero_title" value="{{ old('hero_title', $settings->hero_title) }}" required maxlength="180">@error('hero_title')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label class="form-span">Deskripsi<textarea name="hero_description" rows="3" maxlength="2000">{{ old('hero_description', $settings->hero_description) }}</textarea>@error('hero_description')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label class="form-span">Gambar hero <span class="optional">(opsional, JPG/PNG/WebP, maks. 5 MB, 800 × 500–6000 × 6000 px; tanpa file baru, gambar lama tetap digunakan)</span><input type="file" name="hero_image" accept="image/jpeg,image/png,image/webp">@if ($settings->hero_image_url)<img class="admin-image-preview" src="{{ $settings->hero_image_url }}" alt="Gambar hero saat ini">@endif @error('hero_image')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label class="form-span">Logo <span class="optional">(opsional, JPG/PNG/WebP, maks. 5 MB; tanpa file baru, gambar lama tetap digunakan)</span><input type="file" name="logo" accept="image/jpeg,image/png,image/webp">@if ($settings->logo_url)<img class="admin-image-preview" src="{{ $settings->logo_url }}" alt="Logo saat ini">@endif @error('logo')<span class="field-error">{{ $message }}</span>@enderror</label>
        </div>
        <div class="form-section-heading"><h2>Tampilan saat link dibagikan</h2><p>Judul memakai nama perusahaan dan tagline, lalu deskripsinya dari bagian hero.</p></div>
        <div class="admin-form-grid">
            <div class="form-span share-preview">
                <img src="{{ $settings->share_image_url ?: asset('images/share-default.jpg') }}" alt="Gambar saat link dibagikan">
                <div><strong>{{ $settings->shareTitle() }}</strong><span>{{ $settings->shareDescription() }}</span><small>{{ request()->getHost() }}</small></div>
            </div>
            <label class="form-span">Gambar <span class="optional">(opsional, JPG/PNG, maks. 600 KB, idealnya 1200 × 630 px; tanpa file baru, gambar di atas tetap digunakan)</span><input type="file" name="share_image" accept="image/jpeg,image/png">@error('share_image')<span class="field-error">{{ $message }}</span>@enderror</label>
            @if ($settings->share_image_url)
                <label class="checkbox-label form-span"><input type="checkbox" name="remove_share_image" value="1"> Kembali ke gambar bawaan</label>
            @endif
        </div>
        <div class="form-section-heading"><h2>Sosial media</h2><p>Tambahkan tautan profil perusahaan jika tersedia.</p></div>
        <div class="admin-form-grid">
            <label>Instagram<input type="url" name="instagram_url" value="{{ old('instagram_url', $settings->instagram_url) }}" maxlength="2048" placeholder="https://instagram.com/...">@error('instagram_url')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label>LinkedIn<input type="url" name="linkedin_url" value="{{ old('linkedin_url', $settings->linkedin_url) }}" maxlength="2048" placeholder="https://linkedin.com/...">@error('linkedin_url')<span class="field-error">{{ $message }}</span>@enderror</label>
        </div>
        <div class="form-actions"><button class="button button-dark" type="submit">Simpan perubahan <span>↗</span></button></div>
    </form>
@endsection
