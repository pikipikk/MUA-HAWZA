@extends('layouts.admin')

@section('title', 'Tambah Layanan')
@section('page-title', 'Tambah Layanan')
@section('page-subtitle', 'Buat paket makeup baru untuk katalog')

@section('content')
<div class="container-fluid py-3">
    <div class="row">
        <div class="col-12 col-xl-10">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-3 p-sm-4">
                    <form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data">
                        @csrf
                        @include('admin.services._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection