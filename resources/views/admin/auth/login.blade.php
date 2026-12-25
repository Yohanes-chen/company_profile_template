<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin — {{ config('app.name') }}</title>
    <link rel="stylesheet" href="{{ asset('css/template.css') }}">
</head>
<body class="login-body">
    <main class="login-card">
        <a class="brand" href="{{ route('home') }}"><span class="brand-mark">C</span><span>{{ config('app.name') }}</span></a>
        <p class="eyebrow">AREA ADMIN</p>
        <h1>Selamat datang.</h1>
        <p class="login-intro">Masuk untuk mengelola konten website perusahaan.</p>
        <form action="{{ route('admin.login.store') }}" method="post" class="admin-form">
            @csrf
            <label>Email
                <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                @error('email')<span class="field-error">{{ $message }}</span>@enderror
            </label>
            <label>Kata sandi
                <input type="password" name="password" required autocomplete="current-password">
                @error('password')<span class="field-error">{{ $message }}</span>@enderror
            </label>
            <label class="checkbox-label"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
            <button class="button button-dark button-full" type="submit">Masuk ke dashboard <span aria-hidden="true">↗</span></button>
        </form>
        <a class="login-back" href="{{ route('home') }}">← Kembali ke website</a>
    </main>
</body>
</html>
