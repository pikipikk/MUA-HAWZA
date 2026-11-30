@extends('layouts.admin')

@section('title', 'Tambah Brand')
@section('page-title', 'Tambah Brand')
@section('page-subtitle', 'Brand makeup yang dipakai studio')

@section('content')
<div class="max-w-2xl rounded-3xl border border-[#F2C9C4] bg-white p-6 shadow-sm sm:p-8">
    @include('admin.brands._form', ['action' => route('admin.brands.store'), 'method' => 'POST'])
</div>
@endsection
