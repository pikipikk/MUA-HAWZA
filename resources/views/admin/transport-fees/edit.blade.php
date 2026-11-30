@extends('layouts.admin')

@section('title', 'Edit Ongkos Transport')
@section('page-title', 'Edit Ongkos Transport')
@section('page-subtitle', 'Perbarui area atau biaya transport')

@section('content')
<form method="POST" action="{{ route('admin.transport-fees.update', $fee) }}"
      class="max-w-3xl rounded-3xl border border-[#F2C9C4] bg-white p-6 sm:p-8 shadow-sm">
    @csrf
    @method('PUT')
    @include('admin.transport-fees._form')
</form>
@endsection
