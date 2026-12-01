@extends('layouts.admin')

@section('title', 'Edit Brand')
@section('page-title', 'Edit Brand')
@section('page-subtitle', $brand->name)

@section('content')
<div class="max-w-2xl rounded-3xl border border-[#F2C9C4] bg-white p-6 shadow-sm sm:p-8">
    @include('admin.brands._form', ['action' => route('admin.brands.update', $brand), 'method' => 'PUT', 'brand' => $brand])
</div>
@endsection
