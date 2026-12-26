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
    @endif
    <header class="site-header">
        <div class="container nav-wrap">
            @if ($liveEdit)
                <div class="brand">
            @else
                <a class="brand" href="{{ route('home') }}">
            @endif
                @if ($settings?->logo_url)
                    <img src="{{ $settings->logo_url }}" alt="{{ $settings->company_name }}">
                @else
                    <span class="brand-mark">{{ mb_substr($settings?->company_name ?? 'C', 0, 1) }}</span>
                @endif
                @if ($liveEdit)
                    @livewire('admin.inline-editor', ['field' => 'company_name', 'value' => $settings?->company_name ?? config('app.name')], key('header-company-name'))
                @else
                    <span>{{ $settings?->company_name ?? config('app.name') }}</span>
                @endif
            @if ($liveEdit)
                </div>
            @else
                </a>
            @endif
            <nav class="main-nav" aria-label="Navigasi utama">
                @if ($liveEdit)
                    <span><x-site-text field="nav.about" :value="$staticContent['nav.about'] ?? 'Tentang'" :live-edit="$liveEdit" /></span>
                    <span><x-site-text field="nav.services" :value="$staticContent['nav.services'] ?? 'Layanan'" :live-edit="$liveEdit" /></span>
                    <span><x-site-text field="nav.projects" :value="$staticContent['nav.projects'] ?? 'Portofolio'" :live-edit="$liveEdit" /></span>
                    <span><x-site-text field="nav.contact" :value="$staticContent['nav.contact'] ?? 'Kontak'" :live-edit="$liveEdit" /></span>
                @else
                    <a href="#about"><x-site-text field="nav.about" :value="$staticContent['nav.about'] ?? 'Tentang'" :live-edit="$liveEdit" /></a>
                    <a href="#services"><x-site-text field="nav.services" :value="$staticContent['nav.services'] ?? 'Layanan'" :live-edit="$liveEdit" /></a>
                    <a href="#projects"><x-site-text field="nav.projects" :value="$staticContent['nav.projects'] ?? 'Portofolio'" :live-edit="$liveEdit" /></a>
                    <a href="#contact"><x-site-text field="nav.contact" :value="$staticContent['nav.contact'] ?? 'Kontak'" :live-edit="$liveEdit" /></a>
                @endif
            </nav>
            @if ($liveEdit)
                <span class="button button-small button-dark nav-cta"><x-site-text field="nav.cta" :value="$staticContent['nav.cta'] ?? 'Diskusikan proyek'" :live-edit="$liveEdit" /> <span aria-hidden="true">↗</span></span>
            @else
                <a class="button button-small button-dark nav-cta" href="#contact"><x-site-text field="nav.cta" :value="$staticContent['nav.cta'] ?? 'Diskusikan proyek'" :live-edit="$liveEdit" /> <span aria-hidden="true">↗</span></a>
            @endif
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container hero-grid">
                <div class="hero-copy">
                    <p class="eyebrow"><span class="eyebrow-dot"></span>@if ($liveEdit) @livewire('admin.inline-editor', ['field' => 'tagline', 'value' => $settings?->tagline ?? 'Partner untuk bisnis yang terus bertumbuh'], key('hero-tagline')) @else {{ $settings?->tagline ?? 'Partner untuk bisnis yang terus bertumbuh' }} @endif</p>
                    <h1>@if ($liveEdit) @livewire('admin.inline-editor', ['field' => 'hero_title', 'value' => $settings?->hero_title ?? 'Membangun solusi untuk masa depan.'], key('hero-title')) @else {{ $settings?->hero_title ?? 'Membangun solusi untuk masa depan.' }} @endif</h1>
                    <p class="hero-description">@if ($liveEdit) @livewire('admin.inline-editor', ['field' => 'hero_description', 'value' => $settings?->hero_description ?? 'Kami membantu bisnis berkembang melalui strategi, kreativitas, dan teknologi.'], key('hero-description')) @else {{ $settings?->hero_description ?? 'Kami membantu bisnis berkembang melalui strategi, kreativitas, dan teknologi.' }} @endif</p>
                    <div class="hero-actions">
                        @if ($liveEdit)
                            <span class="button button-dark"><x-site-text field="hero.action_services" :value="$staticContent['hero.action_services'] ?? 'Jelajahi layanan'" :live-edit="$liveEdit" /> <span aria-hidden="true">↗</span></span>
                            <span class="text-link"><x-site-text field="hero.action_about" :value="$staticContent['hero.action_about'] ?? 'Kenali kami'" :live-edit="$liveEdit" /> <span aria-hidden="true">↓</span></span>
                        @else
                            <a class="button button-dark" href="#services"><x-site-text field="hero.action_services" :value="$staticContent['hero.action_services'] ?? 'Jelajahi layanan'" :live-edit="$liveEdit" /> <span aria-hidden="true">↗</span></a>
                            <a class="text-link" href="#about"><x-site-text field="hero.action_about" :value="$staticContent['hero.action_about'] ?? 'Kenali kami'" :live-edit="$liveEdit" /> <span aria-hidden="true">↓</span></a>
                        @endif
                    </div>
                </div>
                @if ($liveEdit)
                    @livewire('admin.hero-image-editor', ['imageUrl' => $settings?->hero_image_url ?? ''], key('hero-image-editor'))
                @else
                    <div class="hero-visual" @if ($settings?->hero_image_url) style="background-image: linear-gradient(135deg, rgba(20, 42, 38, .08), rgba(20, 42, 38, .28)), url('{{ $settings->hero_image_url }}')" @endif>
                        <div class="hero-visual-top"><span><x-site-text field="hero.visual_idea" :value="$staticContent['hero.visual_idea'] ?? 'IDEA'" :live-edit="$liveEdit" /></span><span>—</span><span><x-site-text field="hero.visual_impact" :value="$staticContent['hero.visual_impact'] ?? 'IMPACT'" :live-edit="$liveEdit" /></span></div>
                        <div class="hero-orbit orbit-one"></div>
                        <div class="hero-orbit orbit-two"></div>
                        <div class="hero-visual-bottom">
                            <span class="hero-symbol">✳</span>
                            <span class="pre-line"><x-site-text field="hero.visual_caption" :value="$staticContent['hero.visual_caption'] ?? 'Berpikir lebih jauh.'.PHP_EOL.'Menciptakan lebih baik.'" :live-edit="$liveEdit" /></span>
                        </div>
                        <span class="hero-visual-index"><x-site-text field="hero.visual_index" :value="$staticContent['hero.visual_index'] ?? '01 / 04'" :live-edit="$liveEdit" /></span>
                    </div>
                @endif
            </div>
            <div class="container hero-foot">
                <span><x-site-text field="hero.footer_note" :value="$staticContent['hero.footer_note'] ?? 'Strategi yang tepat, dampak yang nyata.'" :live-edit="$liveEdit" /></span>
                <a href="#about" aria-label="Lihat tentang perusahaan">↓</a>
            </div>
        </section>

        <section class="section section-about" id="about">
            <div class="container about-grid" data-scroll-reveal>
                <div>
                    <p class="eyebrow"><x-site-text field="about.label" :value="$staticContent['about.label'] ?? '01 — Tentang kami'" :live-edit="$liveEdit" /></p>
                    <h2>@if ($liveEdit) @livewire('admin.inline-editor', ['field' => 'tagline', 'value' => $settings?->tagline ?? 'Bertumbuh bersama, menciptakan perubahan.'], key('about-tagline')) @else {{ $settings?->tagline ?? 'Bertumbuh bersama, menciptakan perubahan.' }} @endif</h2>
                </div>
                <div class="about-copy">
                    <p>@if ($liveEdit) @livewire('admin.inline-editor', ['field' => 'about', 'value' => $settings?->about ?? 'Ceritakan perjalanan, nilai, dan keunggulan perusahaan Anda di sini. Bagian ini bisa disesuaikan dari dashboard admin.'], key('about-description')) @else {{ $settings?->about ?? 'Ceritakan perjalanan, nilai, dan keunggulan perusahaan Anda di sini. Bagian ini bisa disesuaikan dari dashboard admin.' }} @endif</p>
                    @if ($liveEdit)
                        <span class="text-link"><x-site-text field="about.action" :value="$staticContent['about.action'] ?? 'Mari berkenalan'" :live-edit="$liveEdit" /> <span aria-hidden="true">↗</span></span>
                    @else
                        <a class="text-link" href="#contact"><x-site-text field="about.action" :value="$staticContent['about.action'] ?? 'Mari berkenalan'" :live-edit="$liveEdit" /> <span aria-hidden="true">↗</span></a>
                    @endif
                </div>
            </div>
        </section>

        <section class="section section-services" id="services">
            <div class="container">
                <div class="section-heading" data-scroll-reveal>
                    <div>
                        <p class="eyebrow"><x-site-text field="services.label" :value="$staticContent['services.label'] ?? '02 — Yang kami lakukan'" :live-edit="$liveEdit" /></p>
                        <h2 class="pre-line"><x-site-text field="services.title" :value="$staticContent['services.title'] ?? 'Layanan untuk langkah'.PHP_EOL.'berikutnya.'" :live-edit="$liveEdit" /></h2>
                    </div>
                    <p class="section-aside"><x-site-text field="services.intro" :value="$staticContent['services.intro'] ?? 'Dari ide awal hingga pelaksanaan, kami hadir sebagai partner di setiap tahap perjalanan.'" :live-edit="$liveEdit" /></p>
                </div>
                <div class="service-grid">
                    @forelse ($services as $index => $service)
                        <article class="service-card" data-scroll-reveal>
                            <span class="service-number">@if ($liveEdit) @livewire('admin.inline-editor', ['recordType' => 'service', 'recordId' => $service->id, 'field' => 'icon', 'value' => $service->icon ?: sprintf('%02d', $index + 1)], key('service-icon-'.$service->id)) @else {{ $service->icon ?: sprintf('%02d', $index + 1) }} @endif</span>
                            <h3>@if ($liveEdit) @livewire('admin.inline-editor', ['recordType' => 'service', 'recordId' => $service->id, 'field' => 'title', 'value' => $service->title], key('service-title-'.$service->id)) @else {{ $service->title }} @endif</h3>
                            <p>@if ($liveEdit) @livewire('admin.inline-editor', ['recordType' => 'service', 'recordId' => $service->id, 'field' => 'description', 'value' => $service->description], key('service-description-'.$service->id)) @else {{ $service->description }} @endif</p>
                            <span class="card-arrow" aria-hidden="true">↗</span>
                        </article>
                    @empty
                        <p class="empty-state"><x-site-text field="services.empty" :value="$staticContent['services.empty'] ?? 'Layanan akan segera ditampilkan.'" :live-edit="$liveEdit" /></p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="section section-projects" id="projects">
            <div class="container">
                <div class="section-heading" data-scroll-reveal>
                    <div>
                        <p class="eyebrow"><x-site-text field="projects.label" :value="$staticContent['projects.label'] ?? '03 — Pilihan karya'" :live-edit="$liveEdit" /></p>
                        <h2 class="pre-line"><x-site-text field="projects.title" :value="$staticContent['projects.title'] ?? 'Ide yang menjadi'.PHP_EOL.'kenyataan.'" :live-edit="$liveEdit" /></h2>
                    </div>
                    <p class="section-aside"><x-site-text field="projects.intro" :value="$staticContent['projects.intro'] ?? 'Beberapa kolaborasi yang menggambarkan cara kami berpikir dan bekerja.'" :live-edit="$liveEdit" /></p>
                </div>
                <div class="project-grid">
                    @forelse ($projects as $index => $project)
                        <article class="project-card project-tone-{{ ($index % 3) + 1 }}" data-scroll-reveal>
                            <div class="project-art">
                                @if ($project->image_url)
                                    <img src="{{ $project->image_url }}" alt="{{ $project->title }}" loading="lazy">
                                @else
                                    <span class="project-art-shape" aria-hidden="true"></span>
                                    <span class="project-art-label">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                @endif
                                @if ($project->project_url)
                                    <a class="project-open" href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer" aria-label="Buka proyek {{ $project->title }}">↗</a>
                                @endif
                            </div>
                            <div class="project-meta">
                                <div>
                                    @if ($liveEdit)
                                        <p class="project-category">@livewire('admin.inline-editor', ['recordType' => 'project', 'recordId' => $project->id, 'field' => 'category', 'value' => $project->category ?? 'Kategori proyek'], key('project-category-'.$project->id))</p>
                                        <h3>@livewire('admin.inline-editor', ['recordType' => 'project', 'recordId' => $project->id, 'field' => 'title', 'value' => $project->title], key('project-title-'.$project->id))</h3>
                                    @else
                                        @if ($project->category)<p class="project-category">{{ $project->category }}</p>@endif
                                        <h3>{{ $project->title }}</h3>
                                    @endif
                                </div>
                                <p>@if ($liveEdit) @livewire('admin.inline-editor', ['recordType' => 'project', 'recordId' => $project->id, 'field' => 'description', 'value' => $project->description], key('project-description-'.$project->id)) @else {{ $project->description }} @endif</p>
                            </div>
                        </article>
                    @empty
                        <p class="empty-state"><x-site-text field="projects.empty" :value="$staticContent['projects.empty'] ?? 'Portofolio akan segera ditampilkan.'" :live-edit="$liveEdit" /></p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="contact-section" id="contact">
            <div class="container contact-grid" data-scroll-reveal>
                <div class="contact-intro">
                    <p class="eyebrow eyebrow-light"><x-site-text field="contact.label" :value="$staticContent['contact.label'] ?? '04 — Mari terhubung'" :live-edit="$liveEdit" /></p>
                    <h2 class="pre-line"><x-site-text field="contact.title" :value="$staticContent['contact.title']" :live-edit="$liveEdit" /></h2>
                    <p><x-site-text field="contact.intro" :value="$staticContent['contact.intro'] ?? 'Ceritakan apa yang sedang Anda rencanakan. Kami siap mendengarkan.'" :live-edit="$liveEdit" /></p>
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
                        @if ($settings?->instagram_url)
                            @if ($liveEdit)
                                <span><x-site-text field="social.instagram" :value="$staticContent['social.instagram'] ?? 'Instagram'" :live-edit="$liveEdit" /> ↗</span>
                            @else
                                <a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener noreferrer"><x-site-text field="social.instagram" :value="$staticContent['social.instagram'] ?? 'Instagram'" :live-edit="$liveEdit" /> ↗</a>
                            @endif
                        @endif
                        @if ($settings?->linkedin_url)
                            @if ($liveEdit)
                                <span><x-site-text field="social.linkedin" :value="$staticContent['social.linkedin'] ?? 'LinkedIn'" :live-edit="$liveEdit" /> ↗</span>
                            @else
                                <a href="{{ $settings->linkedin_url }}" target="_blank" rel="noopener noreferrer"><x-site-text field="social.linkedin" :value="$staticContent['social.linkedin'] ?? 'LinkedIn'" :live-edit="$liveEdit" /> ↗</a>
                            @endif
                        @endif
                    </div>
                </div>
                <form class="contact-form" action="{{ route('contact.store') }}" method="post">
                    @csrf
                    @if (session('contact_sent'))
                        <div class="alert alert-success"><x-site-text field="contact.success" :value="$staticContent['contact.success'] ?? 'Terima kasih, pesan Anda sudah kami terima.'" :live-edit="$liveEdit" /></div>
                    @endif
                    <div class="form-row">
                        <label><x-site-text field="form.name" :value="$staticContent['form.name'] ?? 'Nama lengkap'" :live-edit="$liveEdit" /><input name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name">@error('name')<span class="field-error">{{ $message }}</span>@enderror</label>
                        <label><x-site-text field="form.email" :value="$staticContent['form.email'] ?? 'Email'" :live-edit="$liveEdit" /><input type="email" name="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email">@error('email')<span class="field-error">{{ $message }}</span>@enderror</label>
                    </div>
                    <div class="form-row">
                        <label><x-site-text field="form.phone" :value="$staticContent['form.phone'] ?? 'Nomor telepon'" :live-edit="$liveEdit" /> <span class="optional"><x-site-text field="form.phone_optional" :value="$staticContent['form.phone_optional'] ?? '(opsional)'" :live-edit="$liveEdit" /></span><input name="phone" value="{{ old('phone') }}" maxlength="40" autocomplete="tel">@error('phone')<span class="field-error">{{ $message }}</span>@enderror</label>
                        <label><x-site-text field="form.subject" :value="$staticContent['form.subject'] ?? 'Subjek'" :live-edit="$liveEdit" /> <span class="optional"><x-site-text field="form.subject_optional" :value="$staticContent['form.subject_optional'] ?? '(opsional)'" :live-edit="$liveEdit" /></span><input name="subject" value="{{ old('subject') }}" maxlength="160">@error('subject')<span class="field-error">{{ $message }}</span>@enderror</label>
                    </div>
                    <label><x-site-text field="form.message" :value="$staticContent['form.message'] ?? 'Pesan'" :live-edit="$liveEdit" /><textarea name="message" rows="4" required maxlength="5000">{{ old('message') }}</textarea>@error('message')<span class="field-error">{{ $message }}</span>@enderror</label>
                    @if ($liveEdit)
                        <span class="button button-light"><x-site-text field="form.submit" :value="$staticContent['form.submit'] ?? 'Kirim pesan'" :live-edit="$liveEdit" /> <span aria-hidden="true">↗</span></span>
                    @else
                        <button class="button button-light" type="submit"><x-site-text field="form.submit" :value="$staticContent['form.submit'] ?? 'Kirim pesan'" :live-edit="$liveEdit" /> <span aria-hidden="true">↗</span></button>
                    @endif
                </form>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-wrap">
            @if ($liveEdit)
                <div class="brand brand-footer">
            @else
                <a class="brand brand-footer" href="{{ route('home') }}">
            @endif
                <span class="brand-mark">{{ mb_substr($settings?->company_name ?? 'C', 0, 1) }}</span>
                @if ($liveEdit)
                    @livewire('admin.inline-editor', ['field' => 'company_name', 'value' => $settings?->company_name ?? config('app.name')], key('footer-company-name'))
                @else
                    <span>{{ $settings?->company_name ?? config('app.name') }}</span>
                @endif
            @if ($liveEdit)
                </div>
            @else
                </a>
            @endif
            <span>© {{ now()->year }} @if ($liveEdit) @livewire('admin.inline-editor', ['field' => 'company_name', 'value' => $settings?->company_name ?? config('app.name')], key('copyright-company-name')) @else {{ $settings?->company_name ?? config('app.name') }} @endif. <x-site-text field="footer.copyright" :value="$staticContent['footer.copyright'] ?? 'Hak cipta dilindungi.'" :live-edit="$liveEdit" /></span>
        </div>
    </footer>
@endsection
