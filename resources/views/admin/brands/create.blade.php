@extends('layouts.admin')

@section('title', 'Tambah Brand')
@section('page-title', 'Tambah Brand')
@section('page-subtitle', 'Brand makeup yang dipakai studio')

@section('content')
<div class="row">
    <div class="col-12 col-lg-8 col-xl-7">
        <div class="card border rounded-4 bg-white shadow-sm" style="border-color: var(--mua-blush) !important;">
            <div class="card-body p-4 p-sm-5">
                @include('admin.brands._form', [
                    'action' => route('admin.brands.store'),
                    'method' => 'POST',
                ])
            </div>
        </div>
    </div>
</div>
@endsection