@extends('layouts.admin')

@section('title', 'Edit Brand')
@section('page-title', 'Edit Brand')
@section('page-subtitle', $brand->name)

@section('content')
<div class="row">
    <div class="col-12 col-lg-8 col-xl-7">
        <div class="card border rounded-4 bg-white shadow-sm" style="border-color: var(--mua-blush) !important;">
            <div class="card-body p-4 p-sm-5">
                @include('admin.brands._form', [
                    'action' => route('admin.brands.update', $brand),
                    'method' => 'PUT',
                    'brand' => $brand,
                ])
            </div>
        </div>
    </div>
</div>
@endsection