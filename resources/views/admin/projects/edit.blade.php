@extends('layouts.admin', ['title' => 'Edit proyek'])

@section('content')
    <div class="page-heading"><div><p class="eyebrow">KONTEN WEBSITE</p><h1>Edit proyek</h1><p>Perbarui informasi proyek.</p></div></div>
    <form action="{{ route('admin.projects.update', $project) }}" method="post" enctype="multipart/form-data" class="admin-panel admin-form">
        @include('admin.projects.form')
    </form>
@endsection
