@extends('layouts.admin')

@section('title', 'Edit Portofolio')

@section('content')
<div class="mb-4">
    <div class="text-uppercase small fw-bold" style="color: var(--mua-gold); letter-spacing: 1.5px;">
        Admin Studio
    </div>
    <h1 class="h3 mb-1 fw-bold" style="color: var(--mua-espresso);">Edit Look Portofolio</h1>
    <p class="text-muted small mb-0">Perbarui detail look: <strong>{{ $portfolio->title }}</strong>.</p>
</div>

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4 p-md-5">
        <form action="{{ route('admin.portfolios.update', $portfolio) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.portfolios._form', [
                'portfolio'   => $portfolio,
                'submitLabel' => 'Perbarui Portofolio',
            ])
        </form>
    </div>
</div>
@endsection