@extends('layouts.admin', ['title' => 'Detail pesan'])

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">KOMUNIKASI</p><h1>Pesan dari {{ $message->name }}</h1><p>Diterima {{ $message->created_at->format('d M Y, H:i') }}</p></div>
        <a class="button button-outline" href="{{ route('admin.messages.index') }}">← Kembali ke pesan</a>
    </div>
    <article class="admin-panel message-detail">
        <div class="message-detail-meta">
            <div><span>Email</span><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></div>
            @if ($message->phone)<div><span>Telepon</span><a href="tel:{{ preg_replace('/[^0-9+]/', '', $message->phone) }}">{{ $message->phone }}</a></div>@endif
            @if ($message->subject)<div><span>Subjek</span><strong>{{ $message->subject }}</strong></div>@endif
        </div>
        <div class="message-detail-body">{{ $message->message }}</div>
        <form action="{{ route('admin.messages.destroy', $message) }}" method="post" onsubmit="return confirm('Hapus pesan ini?')">
            @csrf
            @method('delete')
            <button class="button button-danger" type="submit">Hapus pesan</button>
        </form>
    </article>
@endsection
