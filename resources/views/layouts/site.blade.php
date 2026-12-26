<!doctype html>
<html lang="id" @if (session('contact_sent')) class="contact-submitted" @endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php($sharing = $settings ?? new \App\Models\CompanySetting(['company_name' => config('app.name')]))
    <meta name="description" content="{{ $sharing->shareDescription() }}">
    <meta property="og:type" content="website">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $sharing->company_name }}">
    <meta property="og:title" content="{{ $sharing->shareTitle() }}">
    <meta property="og:description" content="{{ $sharing->shareDescription() }}">
    <meta property="og:url" content="{{ route('home') }}">
    <meta property="og:image" content="{{ url($sharing->share_image_url ?: asset('images/share-default.jpg')) }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="{{ $theme->sceneColor('soft') }}">
    <title>{{ $settings?->company_name ?? config('app.name') }}</title>
    <link rel="icon" href="{{ $sharing->logo_url ?: $theme->favicon() }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="{{ $theme->fontUrl() }}" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/template.css') }}">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}">
    <style>{!! $theme->css() !!}</style>
    @if ($theme->shows('services') && $services->contains(fn ($service) => filled($service->illustration)))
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
