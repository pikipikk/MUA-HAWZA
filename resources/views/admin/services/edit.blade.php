@extends('layouts.admin')

@section('title', 'Edit Layanan')
@section('page-title', 'Edit Layanan')
@section('page-subtitle', 'Perbarui data paket makeup')

@section('content')
<form method="POST" action="{{ route('admin.services.update', $service) }}" enctype="multipart/form-data"
      class="max-w-4xl rounded-3xl border border-[#F2C9C4] bg-white p-6 sm:p-8 shadow-sm">
    @csrf
    @method('PUT')
    @include('admin.services._form')
</form>
@endsection
