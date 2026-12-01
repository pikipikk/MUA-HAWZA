@extends('layouts.admin')

@section('title', 'Tambah Portofolio')
@section('page-title', 'Tambah Portofolio')
@section('page-subtitle', 'Hasil makeup yang tampil di galeri beranda')

@section('content')
<div class="row">
    <div class="col-12 col-lg-8 col-xl-7">
        <div class="card border rounded-4 bg-white shadow-sm" style="border-color: var(--mua-blush) !important;">
            <div class="card-body p-4 p-sm-5">
                @include('admin.portfolios._form', [
                    'action' => route('admin.portfolios.store'),
                    'method' => 'POST',
                ])
            </div>
        </div>
    </div>
</div>
@endsection