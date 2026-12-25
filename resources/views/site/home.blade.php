@extends('layouts.site')

@section('content')
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="{{ route('home') }}">
                @if ($settings?->logo_url)
                    <img src="{{ $settings->logo_url }}" alt="{{ $settings->company_name }}">
                @else
                    <span class="brand-mark">{{ mb_substr($settings?->company_name ?? 'C', 0, 1) }}</span>
                @endif
                <span>{{ $settings?->company_name ?? config('app.name') }}</span>
            </a>
            <nav class="main-nav" aria-label="Navigasi utama">
                <a href="#about">Tentang</a>
                <a href="#services">Layanan</a>
                <a href="#projects">Portofolio</a>
                <a href="#contact">Kontak</a>
            </nav>
            <a class="button button-small button-dark nav-cta" href="#contact">Diskusikan proyek <span aria-hidden="true">↗</span></a>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="container hero-grid">
                <div class="hero-copy">
                    <p class="eyebrow"><span class="eyebrow-dot"></span>{{ $settings?->tagline ?? 'Partner untuk bisnis yang terus bertumbuh' }}</p>
                    <h1>{{ $settings?->hero_title ?? 'Membangun solusi untuk masa depan.' }}</h1>
                    <p class="hero-description">{{ $settings?->hero_description ?? 'Kami membantu bisnis berkembang melalui strategi, kreativitas, dan teknologi.' }}</p>
                    <div class="hero-actions">
                        <a class="button button-dark" href="#services">Jelajahi layanan <span aria-hidden="true">↗</span></a>
                        <a class="text-link" href="#about">Kenali kami <span aria-hidden="true">↓</span></a>
                    </div>
                </div>
                <div class="hero-visual" @if ($settings?->hero_image_url) style="background-image: linear-gradient(135deg, rgba(20, 42, 38, .08), rgba(20, 42, 38, .28)), url('{{ $settings->hero_image_url }}')" @endif>
                    <div class="hero-visual-top"><span>IDEA</span><span>—</span><span>IMPACT</span></div>
                    <div class="hero-orbit orbit-one"></div>
                    <div class="hero-orbit orbit-two"></div>
                    <div class="hero-visual-bottom">
                        <span class="hero-symbol">✳</span>
                        <span>Berpikir lebih jauh.<br>Menciptakan lebih baik.</span>
                    </div>
                    <span class="hero-visual-index">01 / 04</span>
                </div>
            </div>
            <div class="container hero-foot">
                <span>Strategi yang tepat, dampak yang nyata.</span>
                <a href="#about" aria-label="Lihat tentang perusahaan">↓</a>
            </div>
        </section>

        <section class="section section-about" id="about">
            <div class="container about-grid">
                <div>
                    <p class="eyebrow">01 — Tentang kami</p>
                    <h2>{{ $settings?->tagline ?? 'Bertumbuh bersama, menciptakan perubahan.' }}</h2>
                </div>
                <div class="about-copy">
                    <p>{{ $settings?->about ?? 'Ceritakan perjalanan, nilai, dan keunggulan perusahaan Anda di sini. Bagian ini bisa disesuaikan dari dashboard admin.' }}</p>
                    <a class="text-link" href="#contact">Mari berkenalan <span aria-hidden="true">↗</span></a>
                </div>
            </div>
        </section>

        <section class="section section-services" id="services">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">02 — Yang kami lakukan</p>
                        <h2>Layanan untuk langkah<br>berikutnya.</h2>
                    </div>
                    <p class="section-aside">Dari ide awal hingga pelaksanaan, kami hadir sebagai partner di setiap tahap perjalanan.</p>
                </div>
                <div class="service-grid">
                    @forelse ($services as $index => $service)
                        <article class="service-card">
                            <span class="service-number">{{ $service->icon ?: sprintf('%02d', $index + 1) }}</span>
                            <h3>{{ $service->title }}</h3>
                            <p>{{ $service->description }}</p>
                            <span class="card-arrow" aria-hidden="true">↗</span>
                        </article>
                    @empty
                        <p class="empty-state">Layanan akan segera ditampilkan.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="section section-projects" id="projects">
            <div class="container">
                <div class="section-heading">
                    <div>
                        <p class="eyebrow">03 — Pilihan karya</p>
                        <h2>Ide yang menjadi<br>kenyataan.</h2>
                    </div>
                    <p class="section-aside">Beberapa kolaborasi yang menggambarkan cara kami berpikir dan bekerja.</p>
                </div>
                <div class="project-grid">
                    @forelse ($projects as $index => $project)
                        <article class="project-card project-tone-{{ ($index % 3) + 1 }}">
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
                                    @if ($project->category)<p class="project-category">{{ $project->category }}</p>@endif
                                    <h3>{{ $project->title }}</h3>
                                </div>
                                <p>{{ $project->description }}</p>
                            </div>
                        </article>
                    @empty
                        <p class="empty-state">Portofolio akan segera ditampilkan.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="contact-section" id="contact">
            <div class="container contact-grid">
                <div class="contact-intro">
                    <p class="eyebrow eyebrow-light">04 — Mari terhubung</p>
                    <h2>Ada ide?<br>Mari bicarakan.</h2>
                    <p>Ceritakan apa yang sedang Anda rencanakan. Kami siap mendengarkan.</p>
                    <div class="contact-details">
                        @if ($settings?->email)<a href="mailto:{{ $settings->email }}">{{ $settings->email }}</a>@endif
                        @if ($settings?->phone)<a href="tel:{{ preg_replace('/[^0-9+]/', '', $settings->phone) }}">{{ $settings->phone }}</a>@endif
                        @if ($settings?->address)<span>{{ $settings->address }}</span>@endif
                        @if ($settings?->instagram_url)<a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener noreferrer">Instagram ↗</a>@endif
                        @if ($settings?->linkedin_url)<a href="{{ $settings->linkedin_url }}" target="_blank" rel="noopener noreferrer">LinkedIn ↗</a>@endif
                    </div>
                </div>
                <form class="contact-form" action="{{ route('contact.store') }}" method="post">
                    @csrf
                    @if (session('contact_sent'))
                        <div class="alert alert-success">Terima kasih, pesan Anda sudah kami terima.</div>
                    @endif
                    <div class="form-row">
                        <label>Nama lengkap<input name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name">@error('name')<span class="field-error">{{ $message }}</span>@enderror</label>
                        <label>Email<input type="email" name="email" value="{{ old('email') }}" required maxlength="255" autocomplete="email">@error('email')<span class="field-error">{{ $message }}</span>@enderror</label>
                    </div>
                    <div class="form-row">
                        <label>Nomor telepon <span class="optional">(opsional)</span><input name="phone" value="{{ old('phone') }}" maxlength="40" autocomplete="tel">@error('phone')<span class="field-error">{{ $message }}</span>@enderror</label>
                        <label>Subjek <span class="optional">(opsional)</span><input name="subject" value="{{ old('subject') }}" maxlength="160">@error('subject')<span class="field-error">{{ $message }}</span>@enderror</label>
                    </div>
                    <label>Pesan<textarea name="message" rows="4" required maxlength="5000">{{ old('message') }}</textarea>@error('message')<span class="field-error">{{ $message }}</span>@enderror</label>
                    <button class="button button-light" type="submit">Kirim pesan <span aria-hidden="true">↗</span></button>
                </form>
            </div>
        </section>
    </main>

    <footer class="site-footer">
        <div class="container footer-wrap">
            <a class="brand brand-footer" href="{{ route('home') }}">
                <span class="brand-mark">{{ mb_substr($settings?->company_name ?? 'C', 0, 1) }}</span>
                <span>{{ $settings?->company_name ?? config('app.name') }}</span>
            </a>
            <span>© {{ now()->year }} {{ $settings?->company_name ?? config('app.name') }}. Hak cipta dilindungi.</span>
            <a href="{{ route('login') }}">Admin</a>
        </div>
    </footer>
@endsection
