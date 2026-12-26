@extends('layouts.admin', ['title' => 'Tambah proyek'])

@section('content')
    <div class="page-heading"><div><p class="eyebrow">KONTEN WEBSITE</p><h1>Tambah proyek</h1><p>Isi informasi proyek yang ingin ditampilkan.</p></div></div>
    <form action="{{ route('admin.projects.store') }}" method="post" enctype="multipart/form-data" class="admin-panel admin-form">
        @include('admin.projects.form')
    </form>
@endsection
