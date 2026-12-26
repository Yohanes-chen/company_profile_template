<!doctype html>
<html lang="id" @if (session('contact_sent')) class="contact-submitted" @endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $settings?->tagline ?? 'Profil perusahaan dan layanan kami.' }}">
    <title>{{ $settings?->company_name ?? config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/template.css') }}">
    <script src="{{ asset('js/scroll-effects.js') }}" defer></script>
    @if ($liveEdit ?? false)
        @livewireStyles
    @endif
</head>
<body>
    <div class="site-scroll-progress" data-scroll-progress role="progressbar" aria-label="Progres halaman" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
        <span data-scroll-progress-fill></span>
    </div>
    @yield('content')
    @if ($liveEdit ?? false)
        @livewireScripts
    @endif
</body>
</html>
