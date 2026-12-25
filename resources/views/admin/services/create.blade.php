@extends('layouts.admin', ['title' => 'Tambah layanan'])

@section('content')
    <div class="page-heading"><div><p class="eyebrow">KONTEN WEBSITE</p><h1>Tambah layanan</h1><p>Isi informasi layanan baru.</p></div></div>
    <form action="{{ route('admin.services.store') }}" method="post" class="admin-panel admin-form">
        @include('admin.services.form')
    </form>
@endsection
