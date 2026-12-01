@extends('layouts.admin')

@section('title', 'Edit Biaya Transport')
@section('page-title', 'Edit Biaya Transport')
@section('page-subtitle', 'Perbarui area atau biaya transport')

@section('content')
<form method="POST" action="{{ route('admin.transport-fees.update', $fee) }}" class="tf-form-card">
    @csrf
    @method('PUT')
    @include('admin.transport-fees._form')
</form>
@endsection