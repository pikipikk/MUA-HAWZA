@extends('layouts.admin')

@section('title', 'Biaya Transport')
@section('page-title', 'Biaya Transport')
@section('page-subtitle', 'Kelola biaya transport berdasarkan area atau jarak')

@push('styles')
<style>
    .tf-card { overflow: hidden; border-radius: 24px; background: #fff; border: 1px solid var(--mua-blush); box-shadow: 0 1px 3px rgba(0,0,0,.08); }
    .tf-head { padding: 20px; border-bottom: 1px solid rgba(242,201,196,.7); }
    @media (min-width: 576px) { .tf-head { padding: 20px 24px; } }
    .tf-h2 { margin: 0; font-size: 1.5rem; font-weight: 700; color: var(--mua-espresso); line-height: 1.2; }
    .tf-count { margin: 2px 0 0; font-size: 12px; color: rgba(59,42,42,.6); }

    .tf-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px; border-radius: 999px;
        font-size: 12px; font-weight: 600; text-decoration: none; cursor: pointer; transition: all .2s ease; line-height: 1.4;
    }
    .tf-btn-add { background: var(--mua-rose); color: #fff; border: 1px solid var(--mua-rose); padding: 10px 20px; box-shadow: 0 1px 3px rgba(0,0,0,.12); }
    .tf-btn-add:hover { background: #b56d69; border-color: #b56d69; color: #fff; }
    .tf-btn-edit { background: #fff; color: var(--mua-espresso); border: 1px solid var(--mua-blush); padding: 6px 16px; }
    .tf-btn-edit:hover { border-color: var(--mua-rose); color: var(--mua-rose); }
    .tf-btn-del { background: rgba(242,201,196,.3); color: var(--mua-rose); border: 1px solid rgba(201,128,124,.6); padding: 6px 16px; }
    .tf-btn-del:hover { background: var(--mua-rose); color: #fff; }

    .tf-table {
        --bs-table-bg: transparent; --bs-table-hover-bg: rgba(253,244,242,.6);
        --bs-table-color: var(--mua-espresso); min-width: 640px; font-size: 14px;
    }
    .tf-table thead th {
        background: var(--mua-cream); color: rgba(59,42,42,.7); border-bottom: 1px solid rgba(242,201,196,.5);
        font-size: 11px; font-weight: 600; letter-spacing: .08em; text-transform: uppercase; padding: 14px 20px;
    }
    .tf-table tbody td { padding: 16px 20px; border-color: rgba(242,201,196,.5); }
    @media (min-width: 576px) { .tf-table thead th, .tf-table tbody td { padding-left: 24px; padding-right: 24px; } }
    .tf-free {
        display: inline-flex; border-radius: 999px; padding: 4px 12px; font-size: 12px; font-weight: 600;
        color: var(--mua-gold); background: rgba(184,147,90,.1); border: 1px solid rgba(184,147,90,.4);
    }
</style>
@endpush

@section('content')
<div class="tf-card">
    <div class="tf-head d-flex flex-column flex-sm-row align-items-sm-center justify-content-sm-between gap-3">
        <div>
            <h2 class="tf-h2 font-display">Daftar Area</h2>
            <p class="tf-count">{{ $fees->count() }} zona biaya transport</p>
        </div>
        <a href="{{ route('admin.transport-fees.create') }}" class="tf-btn tf-btn-add">+ Tambah Area</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 tf-table">
            <thead>
                <tr>
                    <th scope="col">Area</th>
                    <th scope="col" class="text-end">Biaya</th>
                    <th scope="col">Keterangan</th>
                    <th scope="col" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($fees as $f)
                    <tr>
                        <td class="fw-semibold">{{ $f->area }}</td>
                        <td class="text-end text-nowrap">
                            @if ($f->fee > 0)
                                <span class="fw-semibold">{{ $f->fee_formatted }}</span>
                            @else
                                <span class="tf-free">Gratis</span>
                            @endif
                        </td>
                        <td style="color: rgba(59,42,42,.7);">{{ $f->notes ?: '-' }}</td>
                        <td class="text-end text-nowrap">
                            <div class="d-inline-flex align-items-center gap-2">
                                <a href="{{ route('admin.transport-fees.edit', $f) }}" class="tf-btn tf-btn-edit">Edit</a>
                                <form method="POST" action="{{ route('admin.transport-fees.destroy', $f) }}" class="d-inline"
                                      onsubmit="return confirm('Hapus area ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="tf-btn tf-btn-del">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5" style="color: rgba(59,42,42,.6);">Belum ada data biaya transport.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection