@extends('layouts.admin')

@section('title', 'Edit Portofolio')
@section('page-title', 'Edit Portofolio')
@section('page-subtitle', $portfolio->title)

@section('content')
<div class="row">
    <div class="col-12 col-lg-8 col-xl-7">
        <div class="card border rounded-4 bg-white shadow-sm" style="border-color: var(--mua-blush) !important;">
            <div class="card-body p-4 p-sm-5">
                @include('admin.portfolios._form', [
                    'action' => route('admin.portfolios.update', $portfolio),
                    'method' => 'PUT',
                    'portfolio' => $portfolio,
                ])
            </div>
        </div>
    </div>
</div>
@endsection