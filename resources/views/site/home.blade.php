@extends('layouts.site')

@section('content')
    @if ($liveEdit)
        <div class="live-edit-toolbar">
            <div>
                <strong>Live Edit Website</strong>
                <span>Klik teks yang ingin diubah. Simpan setiap perubahan langsung dari halaman ini.</span>
            </div>
            <div>
                <a href="{{ route('admin.settings.edit') }}">Pengaturan lengkap</a>
                <a class="live-edit-done" href="{{ route('admin.dashboard') }}">Selesai mengedit</a>
            </div>
        </div>
    @else
        <canvas class="site-object" data-site-object aria-hidden="true"></canvas>
    @endif

    <header class="topbar">
        <x-site-link class="brand" :href="route('home')" :live-edit="$liveEdit">
            @if ($settings?->logo_url)
                <img src="{{ $settings->logo_url }}" alt="{{ $settings->company_name }}">
            @endif
            @if ($liveEdit)
                @livewire('admin.inline-editor', ['field' => 'company_name', 'value' => $settings?->company_name ?? config('app.name')], key('header-company-name'))
            @else
                <span>{{ $settings?->company_name ?? config('app.name') }}</span>
            @endif
        </x-site-link>
        <nav class="topbar-nav" aria-label="Navigasi utama">
            @if ($theme->shows('about'))
                <x-site-link href="#about" :live-edit="$liveEdit"><x-site-text field="nav.about" :value="$staticContent['nav.about'] ?? 'Tentang'" :live-edit="$liveEdit" /></x-site-link>
            @endif
            @if ($theme->shows('services'))
                <x-site-link href="#services" :live-edit="$liveEdit"><x-site-text field="nav.services" :value="$staticContent['nav.services'] ?? 'Layanan'" :live-edit="$liveEdit" /></x-site-link>
            @endif
            @if ($theme->shows('projects'))
                <x-site-link href="#projects" :live-edit="$liveEdit"><x-site-text field="nav.projects" :value="$staticContent['nav.projects'] ?? 'Portofolio'" :live-edit="$liveEdit" /></x-site-link>
            @endif
            <x-site-link href="#contact" :live-edit="$liveEdit"><x-site-text field="nav.contact" :value="$staticContent['nav.contact'] ?? 'Kontak'" :live-edit="$liveEdit" /></x-site-link>
        </nav>
        <x-site-link class="button button-dark topbar-cta" href="#contact" :live-edit="$liveEdit"><x-site-text field="nav.cta" :value="$staticContent['nav.cta'] ?? 'Diskusikan proyek'" :live-edit="$liveEdit" /></x-site-link>
    </header>

    <main>
        <section class="scene scene-hero" id="top" data-scene="hero" data-ground="{{ $theme->sceneColor('soft') }}">
            <div class="scene-stage hero-stage">
                <div class="hero-copy" data-hero-copy>
                    <h1>@if ($liveEdit) @livewire('admin.inline-editor', ['field' => 'hero_title', 'value' => $settings?->hero_title ?? 'Membangun solusi untuk masa depan.'], key('hero-title')) @else {{ $settings?->hero_title ?? 'Membangun solusi untuk masa depan.' }} @endif</h1>
                    <p class="lead">@if ($liveEdit) @livewire('admin.inline-editor', ['field' => 'hero_description', 'value' => $settings?->hero_description ?? 'Kami membantu bisnis berkembang melalui strategi, kreativitas, dan teknologi.'], key('hero-description')) @else {{ $settings?->hero_description ?? 'Kami membantu bisnis berkembang melalui strategi, kreativitas, dan teknologi.' }} @endif</p>
                    <div class="hero-actions">
                        @unless ($theme->shows('services') || $theme->shows('about'))
                            <x-site-link class="button button-dark" href="#contact" :live-edit="$liveEdit">{{ $staticContent['nav.cta'] ?? 'Diskusikan proyek' }}</x-site-link>
                        @endunless
                        @if ($theme->shows('services'))
                            <x-site-link class="button button-dark" href="#services" :live-edit="$liveEdit"><x-site-text field="hero.action_services" :value="$staticContent['hero.action_services'] ?? 'Jelajahi layanan'" :live-edit="$liveEdit" /></x-site-link>
                        @endif
                        @if ($theme->shows('about'))
                            <x-site-link class="text-link" href="#about" :live-edit="$liveEdit"><x-site-text field="hero.action_about" :value="$staticContent['hero.action_about'] ?? 'Kenali kami'" :live-edit="$liveEdit" /></x-site-link>
                        @endif
                    </div>
                </div>

                @if ($liveEdit)
                    @livewire('admin.hero-image-editor', ['imageUrl' => $settings?->hero_image_url ?? ''], key('hero-image-editor'))
                @elseif ($settings?->hero_image_url)
                    <div class="hero-frame" data-hero-frame style="background-image: url('{{ $settings->hero_image_url }}')"></div>
                @else
                    <div class="object-slot" data-object="{{ $settings?->heroObject() ?? \App\Models\CompanySetting::DEFAULT_HERO_OBJECT }}" data-tint="{{ $theme->sceneColor('accent') }}" data-hero-slot></div>
                @endif

                <div class="hero-foot" data-hero-foot>
                    <p><x-site-text field="hero.footer_note" :value="$staticContent['hero.footer_note'] ?? 'Strategi yang tepat, dampak yang nyata.'" :live-edit="$liveEdit" /></p>
                    <p class="pre-line"><x-site-text field="hero.visual_caption" :value="$staticContent['hero.visual_caption'] ?? 'Berpikir lebih jauh.'.PHP_EOL.'Menciptakan lebih baik.'" :live-edit="$liveEdit" /></p>
                </div>
            </div>
        </section>

        @if ($theme->shows('about'))
        <section class="scene scene-about" id="about" data-scene="about" data-ground="{{ $theme->sceneColor('paper') }}">
            <div class="wrap about-layout">
                <div class="object-slot" data-object="pebble" data-tint="{{ $theme->sceneColor('pebble') }}"></div>
                <div class="about-copy">
                    <p class="label"><x-site-text field="about.label" :value="$staticContent['about.label'] ?? 'Tentang kami'" :live-edit="$liveEdit" /></p>
                    <h2 data-words>@if ($liveEdit) @livewire('admin.inline-editor', ['field' => 'tagline', 'value' => $settings?->tagline ?? 'Bertumbuh bersama, menciptakan perubahan.'], key('about-tagline')) @else {{ $settings?->tagline ?? 'Bertumbuh bersama, menciptakan perubahan.' }} @endif</h2>
                    <div class="about-body">
                        <p class="lead pre-line">@if ($liveEdit) @livewire('admin.inline-editor', ['field' => 'about', 'value' => $settings?->about ?? 'Ceritakan perjalanan, nilai, dan keunggulan perusahaan Anda di sini. Bagian ini bisa disesuaikan dari dashboard admin.'], key('about-description')) @else{{ $settings?->about ?? 'Ceritakan perjalanan, nilai, dan keunggulan perusahaan Anda di sini. Bagian ini bisa disesuaikan dari dashboard admin.' }}@endif</p>
                        <x-site-link class="text-link" href="#contact" :live-edit="$liveEdit"><x-site-text field="about.action" :value="$staticContent['about.action'] ?? 'Mari berkenalan'" :live-edit="$liveEdit" /></x-site-link>
                    </div>
                </div>
            </div>
        </section>
        @endif

        @if ($theme->shows('services'))
        <section class="scene scene-services" id="services" data-scene="services" data-settle=".8" data-ground="{{ $theme->sceneColor('services') }}">
            <div class="scene-stage">
                <div class="wrap scene-heading">
                    <div>
                        <p class="label"><x-site-text field="services.label" :value="$staticContent['services.label'] ?? 'Yang kami lakukan'" :live-edit="$liveEdit" /></p>
                        <h2 class="pre-line"><x-site-text field="services.title" :value="$staticContent['services.title'] ?? 'Layanan untuk langkah'.PHP_EOL.'berikutnya.'" :live-edit="$liveEdit" /></h2>
                        <p class="scene-intro"><x-site-text field="services.intro" :value="$staticContent['services.intro'] ?? 'Dari ide awal hingga pelaksanaan, kami hadir sebagai partner di setiap tahap perjalanan.'" :live-edit="$liveEdit" /></p>
                    </div>
                    <div class="object-slot" data-object="blossom" data-tint="{{ $theme->sceneColor('blossom') }}"></div>
                </div>
                <div class="wrap deck" data-deck>
                    @forelse ($services as $index => $service)
                        <article @class(['deck-card', 'deck-card-illustrated' => $service->illustration]) style="--i: {{ $index }}">
                            <span class="deck-number">@if ($liveEdit) @livewire('admin.inline-editor', ['recordType' => 'service', 'recordId' => $service->id, 'field' => 'icon', 'value' => $service->icon ?: sprintf('%02d', $index + 1)], key('service-icon-'.$service->id)) @else {{ $service->icon ?: sprintf('%02d', $index + 1) }} @endif</span>
                            @if ($service->illustration)
                                <div class="deck-figure" data-illustration="{{ $service->illustration }}" aria-hidden="true"></div>
                            @endif
                            <h3>@if ($liveEdit) @livewire('admin.inline-editor', ['recordType' => 'service', 'recordId' => $service->id, 'field' => 'title', 'value' => $service->title], key('service-title-'.$service->id)) @else {{ $service->title }} @endif</h3>
                            <p>@if ($liveEdit) @livewire('admin.inline-editor', ['recordType' => 'service', 'recordId' => $service->id, 'field' => 'description', 'value' => $service->description], key('service-description-'.$service->id)) @else {{ $service->description }} @endif</p>
                        </article>
                    @empty
                        <p class="empty-note"><x-site-text field="services.empty" :value="$staticContent['services.empty'] ?? 'Layanan akan segera ditampilkan.'" :live-edit="$liveEdit" /></p>
                    @endforelse
                </div>
            </div>
        </section>
        @endif

        @if ($theme->shows('projects'))
        <section class="scene scene-projects" id="projects" data-scene="projects" data-ground="{{ $theme->sceneColor('soft') }}">
            <div class="scene-stage">
                <div class="wrap scene-heading">
                    <div>
                        <p class="label"><x-site-text field="projects.label" :value="$staticContent['projects.label'] ?? 'Pilihan karya'" :live-edit="$liveEdit" /></p>
                        <h2 class="pre-line"><x-site-text field="projects.title" :value="$staticContent['projects.title'] ?? 'Ide yang menjadi'.PHP_EOL.'kenyataan.'" :live-edit="$liveEdit" /></h2>
                        <p class="scene-intro"><x-site-text field="projects.intro" :value="$staticContent['projects.intro'] ?? 'Beberapa kolaborasi yang menggambarkan cara kami berpikir dan bekerja.'" :live-edit="$liveEdit" /></p>
                    </div>
                    <div class="object-slot" data-object="ribbon" data-tint="{{ $theme->sceneColor('accent') }}"></div>
                </div>
                <div class="gallery">
                    <div class="gallery-track" data-gallery>
                        @forelse ($projects as $index => $project)
                            <article class="gallery-card tone-{{ ($index % 3) + 1 }}">
                                <div class="gallery-art">
                                    @if ($project->image_url)
                                        <img src="{{ $project->image_url }}" alt="{{ $project->title }}" loading="lazy">
                                    @else
                                        <span class="gallery-shape" aria-hidden="true"></span>
                                    @endif
                                    @if ($project->project_url)
                                        <a class="gallery-open" href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer" aria-label="Buka proyek {{ $project->title }}">Buka proyek</a>
                                    @endif
                                </div>
                                <div class="gallery-meta">
                                    <div>
                                        @if ($liveEdit)
                                            <h3>@livewire('admin.inline-editor', ['recordType' => 'project', 'recordId' => $project->id, 'field' => 'title', 'value' => $project->title], key('project-title-'.$project->id))</h3>
                                            <p class="gallery-category">@livewire('admin.inline-editor', ['recordType' => 'project', 'recordId' => $project->id, 'field' => 'category', 'value' => $project->category ?? 'Kategori proyek'], key('project-category-'.$project->id))</p>
                                        @else
                                            <h3>{{ $project->title }}</h3>
                                            @if ($project->category)<p class="gallery-category">{{ $project->category }}</p>@endif
                                        @endif
                                    </div>
                                    <p>@if ($liveEdit) @livewire('admin.inline-editor', ['recordType' => 'project', 'recordId' => $project->id, 'field' => 'description', 'value' => $project->description], key('project-description-'.$project->id)) @else {{ $project->description }} @endif</p>
                                </div>
                            </article>
                        @empty
                            <p class="empty-note"><x-site-text field="projects.empty" :value="$staticContent['projects.empty'] ?? 'Portofolio akan segera ditampilkan.'" :live-edit="$liveEdit" /></p>
                        @endforelse
                    </div>
                </div>
            </div>
        </section>
        @endif

        <section class="scene scene-contact" id="contact" data-scene="contact" data-ground="{{ $theme->sceneColor('soft') }}">
            <div class="contact-ground" data-contact-ground></div>
            <div class="wrap contact-opening">
                <div>
                    <p class="label"><x-site-text field="contact.label" :value="$staticContent['contact.label'] ?? 'Mari terhubung'" :live-edit="$liveEdit" /></p>
                    <h2 class="pre-line"><x-site-text field="contact.title" :value="$staticContent['contact.title']" :live-edit="$liveEdit" /></h2>
                </div>
                <div class="object-slot" data-object="bowl" data-tint="{{ $theme->sceneColor('accent') }}"></div>
            </div>
            <div class="wrap contact-layout">
                <div class="contact-intro">
                    <p class="lead"><x-site-text field="contact.intro" :value="$staticContent['contact.intro'] ?? 'Ceritakan apa yang sedang Anda rencanakan. Kami siap mendengarkan.'" :live-edit="$liveEdit" /></p>
                    <div class="contact-details">
                        @if ($liveEdit)
                            @livewire('admin.inline-editor', ['field' => 'email', 'value' => $settings?->email ?? 'Email perusahaan'], key('contact-email'))
                            @livewire('admin.inline-editor', ['field' => 'phone', 'value' => $settings?->phone ?? 'Nomor telepon'], key('contact-phone'))
                            @livewire('admin.inline-editor', ['field' => 'address', 'value' => $settings?->address ?? 'Alamat perusahaan'], key('contact-address'))
                        @else
                            @if ($settings?->email)<a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a>@endif
                            @if ($settings?->phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->phone) }}">{{ $settings->phone }}</a>@endif
                            @if ($settings?->address)<span>{{ $settings->address }}</span>@endif
                        @endif
                        @if ($settings?->whatsappUrl())
                            <x-site-link :href="$settings->whatsappUrl()" target="_blank" rel="noopener noreferrer" :live-edit="$liveEdit"><x-site-text field="social.whatsapp" :value="$staticContent['social.whatsapp'] ?? 'WhatsApp'" :live-edit="$liveEdit" /></x-site-link>
                        @endif
                        @if ($settings?->instagram_url)
                            <x-site-link :href="$settings->instagram_url" target="_blank" rel="noopener noreferrer" :live-edit="$liveEdit"><x-site-text field="social.instagram" :value="$staticContent['social.instagram'] ?? 'Instagram'" :live-edit="$liveEdit" /></x-site-link>
                        @endif
                        @if ($settings?->linkedin_url)
                            <x-site-link :href="$settings->linkedin_url" target="_blank" rel="noopener noreferrer" :live-edit="$liveEdit"><x-site-text field="social.linkedin" :value="$staticContent['social.linkedin'] ?? 'LinkedIn'" :live-edit="$liveEdit" /></x-site-link>
                        @endif
                    </div>
                </div>
                <form class="contact-form" id="contact-form" action="{{ route('contact.store') }}" method="post">
                    @csrf
                    @if (session('contact_sent'))
                        <div class="alert alert-success" role="status"><x-site-text field="contact.success" :value="$staticContent['contact.success'] ?? 'Terima kasih, pesan Anda sudah kami terima.'" :live-edit="$liveEdit" /></div>
                    @endif
                    <div class="form-row">
                        <label><span><x-site-text field="form.name" :value="$staticContent['form.name'] ?? 'Nama lengkap'" :live-edit="$liveEdit" /></span><input name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name">@error('name')<span class="field-error">{{ $message }}</span>@enderror</label>
                        <label><span><x-site-text field="form.email" :value="$staticContent['form.email'] ?? 'Email'" :live-edit="$liveEdit" /></span><input type="email" name="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email">@error('email')<span class="field-error">{{ $message }}</span>@enderror</label>
                    </div>
                    <div class="form-row">
                        <label><span><x-site-text field="form.phone" :value="$staticContent['form.phone'] ?? 'Nomor telepon'" :live-edit="$liveEdit" /> <span class="optional"><x-site-text field="form.phone_optional" :value="$staticContent['form.phone_optional'] ?? '(opsional)'" :live-edit="$liveEdit" /></span></span><input type="tel" name="phone" value="{{ old('phone') }}" maxlength="40" autocomplete="tel">@error('phone')<span class="field-error">{{ $message }}</span>@enderror</label>
                        <label><span><x-site-text field="form.subject" :value="$staticContent['form.subject'] ?? 'Subjek'" :live-edit="$liveEdit" /> <span class="optional"><x-site-text field="form.subject_optional" :value="$staticContent['form.subject_optional'] ?? '(opsional)'" :live-edit="$liveEdit" /></span></span><input name="subject" value="{{ old('subject') }}" maxlength="160">@error('subject')<span class="field-error">{{ $message }}</span>@enderror</label>
                    </div>
                    <label><span><x-site-text field="form.message" :value="$staticContent['form.message'] ?? 'Pesan'" :live-edit="$liveEdit" /></span><textarea name="message" rows="5" required maxlength="5000">{{ old('message') }}</textarea>@error('message')<span class="field-error">{{ $message }}</span>@enderror</label>
                    @if ($liveEdit)
                        <span class="button button-light"><x-site-text field="form.submit" :value="$staticContent['form.submit'] ?? 'Kirim pesan'" :live-edit="$liveEdit" /></span>
                    @else
                        <button class="button button-light" type="submit"><x-site-text field="form.submit" :value="$staticContent['form.submit'] ?? 'Kirim pesan'" :live-edit="$liveEdit" /></button>
                    @endif
                </form>
            </div>
            <footer class="wrap site-foot">
                @if ($liveEdit)
                    <span>© {{ now()->year }} @livewire('admin.inline-editor', ['field' => 'company_name', 'value' => $settings?->company_name ?? config('app.name')], key('copyright-company-name'))</span>
                @else
                    <span>© {{ now()->year }} {{ $settings?->company_name ?? config('app.name') }}</span>
                @endif
                <span><x-site-text field="footer.copyright" :value="$staticContent['footer.copyright'] ?? 'Hak cipta dilindungi.'" :live-edit="$liveEdit" /></span>
            </footer>
        </section>
    </main>

    @unless ($liveEdit)
        <nav class="dock" data-dock aria-label="Posisi di halaman">
            @foreach ([
                'top' => 'Mulai',
                'about' => $staticContent['nav.about'] ?? 'Tentang',
                'services' => $staticContent['nav.services'] ?? 'Layanan',
                'projects' => $staticContent['nav.projects'] ?? 'Portofolio',
                'contact' => $staticContent['nav.contact'] ?? 'Kontak',
            ] as $target => $label)
                @continue(! $theme->shows($target))
                <a href="#{{ $target }}" @if ($loop->first) aria-current="true" @endif>
                    <span class="dock-segment"><span class="dock-fill"></span><span class="dock-label"><span>{{ $label }}</span></span></span>
                </a>
            @endforeach
        </nav>
        @if ($settings?->whatsappUrl())
            <a class="whatsapp-button" href="{{ $settings->whatsappUrl() }}" target="_blank" rel="noopener noreferrer" aria-label="Chat lewat WhatsApp">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                <span>Chat</span>
            </a>
        @endif
    @endunless
@endsection
