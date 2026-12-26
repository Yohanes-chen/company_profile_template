<!doctype html>
<html lang="id" @if (session('contact_sent')) class="contact-submitted" @endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="{{ $settings?->tagline ?? 'Profil perusahaan dan layanan kami.' }}">
    <meta name="theme-color" content="#c8d7e1">
    <title>{{ $settings?->company_name ?? config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Host+Grotesk:wght@300..700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/template.css') }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    @if ($services->contains(fn ($service) => filled($service->illustration)))
        <script type="module" src="{{ asset('js/service-illustrations.js') }}"></script>
    @endif
    @if ($liveEdit ?? false)
        @livewireStyles
    @else
        <script type="module" src="{{ asset('js/scroll-effects.js') }}"></script>
    @endif
</head>
<body class="site-body">
    @yield('content')
    @if ($liveEdit ?? false)
        @livewireScripts
    @endif
</body>
</html>
