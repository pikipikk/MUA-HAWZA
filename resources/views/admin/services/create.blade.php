@extends('layouts.admin')

@section('title', 'Tambah Layanan')
@section('page-title', 'Tambah Layanan')
@section('page-subtitle', 'Buat paket makeup baru untuk katalog')

@section('content')
<form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data"
      class="max-w-4xl rounded-3xl border border-[#F2C9C4] bg-white p-6 sm:p-8 shadow-sm">
    @csrf
    @include('admin.services._form')
</form>
@endsection
