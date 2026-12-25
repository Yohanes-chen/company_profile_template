@extends('layouts.admin', ['title' => 'Layanan'])

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">KONTEN WEBSITE</p><h1>Layanan</h1><p>Atur layanan yang ditampilkan kepada calon klien.</p></div>
        <a class="button button-dark" href="{{ route('admin.services.create') }}">Tambah layanan <span>＋</span></a>
    </div>
    <section class="admin-panel table-panel">
        @if ($services->isEmpty())
            <p class="empty-admin">Belum ada layanan. Tambahkan layanan pertama Anda.</p>
        @else
            <div class="admin-table-wrap"><table class="admin-table">
                <thead><tr><th>Nama layanan</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @foreach ($services as $service)
                    <tr>
                        <td><strong>{{ $service->title }}</strong><small>{{ \Illuminate\Support\Str::limit($service->description, 80) }}</small></td>
                        <td>{{ $service->sort_order }}</td>
                        <td><span class="status-pill {{ $service->is_active ? 'status-active' : 'status-inactive' }}">{{ $service->is_active ? 'Tampil' : 'Disembunyikan' }}</span></td>
                        <td><div class="table-actions"><a href="{{ route('admin.services.edit', $service) }}">Edit</a><form action="{{ route('admin.services.destroy', $service) }}" method="post" onsubmit="return confirm('Hapus layanan ini?')">@csrf @method('delete')<button type="submit">Hapus</button></form></div></td>
                    </tr>
                @endforeach
                </tbody>
            </table></div>
            <div class="pagination-wrap">{{ $services->links() }}</div>
        @endif
    </section>
@endsection
