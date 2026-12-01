@extends('layouts.admin')

@section('title', 'Edit Layanan')
@section('page-title', 'Edit Layanan')
@section('page-subtitle', 'Perbarui data paket makeup')

@section('content')
<div class="container-fluid py-3">
    <div class="row">
        <div class="col-12 col-xl-10">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-3 p-sm-4">
                    <form method="POST" action="{{ route('admin.services.update', $service) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        @include('admin.services._form')
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection