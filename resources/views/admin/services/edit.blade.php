@extends('layouts.admin', ['title' => 'Edit layanan'])

@section('content')
    <div class="page-heading"><div><p class="eyebrow">KONTEN WEBSITE</p><h1>Edit layanan</h1><p>Perbarui informasi layanan.</p></div></div>
    <form action="{{ route('admin.services.update', $service) }}" method="post" class="admin-panel admin-form">
        @include('admin.services.form')
    </form>
@endsection
