@extends('layouts.admin', ['title' => 'Ringkasan'])

@section('content')
    <div class="page-heading">
        <div>
            <p class="eyebrow">SELAMAT DATANG</p>
            <h1>Ringkasan website</h1>
            <p>Kelola informasi perusahaan dan lihat aktivitas terbaru.</p>
        </div>
        <a class="button button-dark" href="{{ route('home') }}" target="_blank" rel="noopener noreferrer">Lihat website <span>↗</span></a>
    </div>

    <div class="stats-grid">
        <article class="stat-card"><span>Total layanan</span><strong>{{ $serviceCount }}</strong><a href="{{ route('admin.services.index') }}">Kelola layanan →</a></article>
        <article class="stat-card"><span>Total portofolio</span><strong>{{ $projectCount }}</strong><a href="{{ route('admin.projects.index') }}">Kelola portofolio →</a></article>
        <article class="stat-card"><span>Pesan belum dibaca</span><strong>{{ $unreadMessageCount }}</strong><a href="{{ route('admin.messages.index') }}">Lihat pesan →</a></article>
    </div>

    <section class="admin-panel">
        <div class="panel-heading"><div><h2>Pesan terbaru</h2><p>Pesan dari formulir kontak website.</p></div><a class="text-link" href="{{ route('admin.messages.index') }}">Semua pesan ↗</a></div>
        @forelse ($recentMessages as $message)
            <a class="message-row {{ $message->is_read ? '' : 'message-unread' }}" href="{{ route('admin.messages.show', $message) }}">
                <span class="message-dot"></span>
                <span class="message-main"><strong>{{ $message->name }}</strong><small>{{ $message->subject ?: \Illuminate\Support\Str::limit($message->message, 70) }}</small></span>
                <time>{{ $message->created_at->format('d M Y') }}</time>
            </a>
        @empty
            <p class="empty-admin">Belum ada pesan masuk.</p>
        @endforelse
    </section>
@endsection
