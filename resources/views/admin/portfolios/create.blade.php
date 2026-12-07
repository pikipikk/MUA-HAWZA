@extends('layouts.admin')

@section('title', 'Tambah Portofolio')

@section('content')
<div class="mb-4">
    <div class="text-uppercase small fw-bold" style="color: var(--mua-gold); letter-spacing: 1.5px;">
        Admin Studio
    </div>
    <h1 class="h3 mb-1 fw-bold" style="color: var(--mua-espresso);">Tambah Look Portofolio</h1>
    <p class="text-muted small mb-0">Unggah dokumentasi hasil riasan baru untuk ditampilkan di galeri.</p>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4 p-md-5">
        <form action="{{ route('admin.portfolios.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('admin.portfolios._form', ['submitLabel' => 'Simpan Portofolio'])
        </form>
    </div>
</div>
@endsection