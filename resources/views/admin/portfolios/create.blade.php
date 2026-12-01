@extends('layouts.admin')

@section('title', 'Tambah Portofolio')
@section('page-title', 'Tambah Portofolio')
@section('page-subtitle', 'Hasil makeup yang tampil di galeri beranda')

@section('content')
<div class="max-w-2xl rounded-3xl border border-[#F2C9C4] bg-white p-6 shadow-sm sm:p-8">
    @include('admin.portfolios._form', ['action' => route('admin.portfolios.store'), 'method' => 'POST'])
</div>
@endsection
