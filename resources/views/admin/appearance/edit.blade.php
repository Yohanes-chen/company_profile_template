@extends('layouts.admin', ['title' => 'Tampilan'])

@section('content')
    @php
        $selectedPalette = old('palette', $theme->paletteName());
        $selectedFont = old('font', $theme->fontName());
        $colors = [...$theme->colors(), ...array_filter((array) old('colors', $theme->pickedColors()), 'is_string')];
        $shownSections = session()->hasOldInput()
            ? (array) old('sections', [])
            : array_filter(array_keys(\App\SiteTheme::SECTIONS), $theme->shows(...));
    @endphp
    <div class="page-heading">
        <div><p class="eyebrow">DESAIN WEBSITE</p><h1>Tampilan</h1><p>Pilih warna, font, dan bagian yang tampil. Pratinjau berubah langsung, website baru berubah setelah disimpan.</p></div>
    </div>
    <div class="appearance-layout">
        <form action="{{ route('admin.appearance.update') }}" method="post" class="admin-panel admin-form appearance-form" data-appearance data-preview-url="{{ route('admin.appearance.preview') }}">
            @csrf
            @method('put')
            <fieldset>
                <legend>Warna</legend>
                @foreach (\App\SiteTheme::PALETTES as $name => $palette)
                    <label class="choice">
                        <input type="radio" name="palette" value="{{ $name }}" @checked($selectedPalette === $name) data-dark="{{ $palette['dark'] }}" data-soft="{{ $palette['soft'] }}" data-accent="{{ $palette['accent'] }}">
                        <span class="swatches" aria-hidden="true"><i style="background: {{ $palette['dark'] }}"></i><i style="background: {{ $palette['soft'] }}"></i><i style="background: {{ $palette['accent'] }}"></i></span>
                        <span>{{ $palette['label'] }}</span>
                    </label>
                @endforeach
                <label class="choice">
                    <input type="radio" name="palette" value="custom" @checked($selectedPalette === 'custom')>
                    <span class="swatches" aria-hidden="true"><i class="swatch-custom"></i></span>
                    <span>Warna sendiri</span>
                </label>
                <div class="color-pickers">
                    <label>Gelap <span class="optional">teks</span><input type="color" name="colors[dark]" value="{{ $colors['dark'] }}"></label>
                    <label>Latar <span class="optional">lembut</span><input type="color" name="colors[soft]" value="{{ $colors['soft'] }}"></label>
                    <label>Aksen <span class="optional">objek 3D</span><input type="color" name="colors[accent]" value="{{ $colors['accent'] }}"></label>
                    <p>Warna yang membuat teks sulit dibaca digeser sedikit secara otomatis.</p>
                </div>
                @foreach (['palette', 'colors', 'colors.dark', 'colors.soft', 'colors.accent'] as $field)
                    @error($field)<span class="field-error">{{ $message }}</span>@enderror
                @endforeach
            </fieldset>
            <fieldset>
                <legend>Font</legend>
                @foreach (\App\SiteTheme::FONTS as $name => $font)
                    <label class="choice choice-font">
                        <input type="radio" name="font" value="{{ $name }}" @checked($selectedFont === $name)>
                        <span style="font-family: '{{ $font['display'] }}', sans-serif; font-weight: {{ $font['weight'] }}">{{ $font['label'] }}</span>
                        <small>{{ $font['display'] }}</small>
                    </label>
                @endforeach
                @error('font')<span class="field-error">{{ $message }}</span>@enderror
            </fieldset>
            <fieldset>
                <legend>Bagian yang tampil</legend>
                @foreach (\App\SiteTheme::SECTIONS as $name => $label)
                    <label class="checkbox-label"><input type="checkbox" name="sections[]" value="{{ $name }}" @checked(in_array($name, $shownSections, true))> {{ $label }}</label>
                @endforeach
                <p>Pembuka dan Kontak selalu tampil. Isi bagian yang disembunyikan tidak dihapus.</p>
            </fieldset>
            <div class="form-actions"><button class="button button-dark" type="submit">Simpan tampilan <span>↗</span></button></div>
        </form>
        <section class="appearance-preview" aria-label="Pratinjau website">
            <div class="preview-sizes" role="group" aria-label="Ukuran pratinjau">
                <button type="button" data-preview-width="1280" aria-pressed="true">Desktop</button>
                <button type="button" data-preview-width="390" aria-pressed="false">HP</button>
            </div>
            <div class="preview-frame" data-preview-frame><iframe title="Pratinjau website"></iframe></div>
        </section>
    </div>
    @foreach (\App\SiteTheme::FONTS as $font)
        <link rel="stylesheet" href="https://fonts.googleapis.com/css2?{{ $font['query'] }}&display=swap">
    @endforeach
    <script type="module" src="{{ asset('js/appearance.js') }}"></script>
@endsection
