@extends('layouts.admin')

@section('title', 'Edit Portofolio')
@section('page-title', 'Edit Portofolio')
@section('page-subtitle', $portfolio->title)

@section('content')
<div class="max-w-2xl rounded-3xl border border-[#F2C9C4] bg-white p-6 shadow-sm sm:p-8">
    @include('admin.portfolios._form', ['action' => route('admin.portfolios.update', $portfolio), 'method' => 'PUT', 'portfolio' => $portfolio])
</div>
@endsection
