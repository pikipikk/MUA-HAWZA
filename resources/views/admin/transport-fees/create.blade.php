@extends('layouts.admin')

@section('title', 'Tambah Ongkos Transport')
@section('page-title', 'Tambah Ongkos Transport')
@section('page-subtitle', 'Tambahkan area atau jarak baru beserta biayanya')

@section('content')
<form method="POST" action="{{ route('admin.transport-fees.store') }}"
      class="max-w-3xl rounded-3xl border border-[#F2C9C4] bg-white p-6 sm:p-8 shadow-sm">
    @csrf
    @include('admin.transport-fees._form')
</form>
@endsection
