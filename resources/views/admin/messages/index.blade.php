@extends('layouts.admin', ['title' => 'Pesan masuk'])

@section('content')
    <div class="page-heading"><div><p class="eyebrow">KOMUNIKASI</p><h1>Pesan masuk</h1><p>Pesan yang dikirim melalui formulir kontak website.</p></div></div>
    <section class="admin-panel table-panel">
        @if ($messages->isEmpty())
            <p class="empty-admin">Belum ada pesan masuk.</p>
        @else
            <div class="admin-table-wrap"><table class="admin-table">
                <thead><tr><th>Pengirim</th><th>Subjek / pesan</th><th>Tanggal</th><th>Status</th></tr></thead>
                <tbody>
                @foreach ($messages as $message)
                    <tr class="{{ $message->is_read ? '' : 'row-unread' }}">
                        <td><a class="table-primary-link" href="{{ route('admin.messages.show', $message) }}">{{ $message->name }}</a><small>{{ $message->email }}</small></td>
                        <td><a class="table-message-link" href="{{ route('admin.messages.show', $message) }}">{{ $message->subject ?: \Illuminate\Support\Str::limit($message->message, 60) }}</a></td>
                        <td>{{ $message->created_at->format('d M Y, H:i') }}</td>
                        <td><span class="status-pill {{ $message->is_read ? 'status-inactive' : 'status-active' }}">{{ $message->is_read ? 'Dibaca' : 'Baru' }}</span></td>
                    </tr>
                @endforeach
                </tbody>
            </table></div>
            <div class="pagination-wrap">{{ $messages->links() }}</div>
        @endif
    </section>
@endsection
