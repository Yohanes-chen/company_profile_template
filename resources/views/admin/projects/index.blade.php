@extends('layouts.admin', ['title' => 'Portofolio'])

@section('content')
    <div class="page-heading">
        <div><p class="eyebrow">KONTEN WEBSITE</p><h1>Portofolio</h1><p>Tampilkan karya dan proyek pilihan perusahaan.</p></div>
        <a class="button button-dark" href="{{ route('admin.projects.create') }}">Tambah proyek <span>＋</span></a>
    </div>
    <section class="admin-panel table-panel">
        @if ($projects->isEmpty())
            <p class="empty-admin">Belum ada proyek. Tambahkan proyek pertama Anda.</p>
        @else
            <div class="admin-table-wrap"><table class="admin-table">
                <thead><tr><th>Proyek</th><th>Kategori</th><th>Urutan</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @foreach ($projects as $project)
                    <tr>
                        <td><strong>{{ $project->title }}</strong><small>{{ \Illuminate\Support\Str::limit($project->description, 70) }}</small></td>
                        <td>{{ $project->category ?: '—' }}</td>
                        <td>{{ $project->sort_order }}</td>
                        <td><span class="status-pill {{ $project->is_active ? 'status-active' : 'status-inactive' }}">{{ $project->is_active ? 'Tampil' : 'Disembunyikan' }}</span></td>
                        <td><div class="table-actions"><a href="{{ route('admin.projects.edit', $project) }}">Edit</a><form action="{{ route('admin.projects.destroy', $project) }}" method="post" onsubmit="return confirm('Hapus proyek ini?')">@csrf @method('delete')<button type="submit">Hapus</button></form></div></td>
                    </tr>
                @endforeach
                </tbody>
            </table></div>
            <div class="pagination-wrap">{{ $projects->links() }}</div>
        @endif
    </section>
@endsection
