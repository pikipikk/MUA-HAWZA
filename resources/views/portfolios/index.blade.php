@extends('layouts.app')

@section('title', 'Kelola Portofolio')

@section('content')
<div class="container py-4 py-lg-5">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="small text-uppercase fw-bold" style="color: var(--mua-gold); letter-spacing: 1.5px;">Admin Studio</div>
            <h1 class="font-display fw-bold mb-0" style="color: var(--mua-espresso);">Daftar Portofolio</h1>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.home.edit') }}" class="btn btn-outline-secondary rounded-pill px-4">Edit Beranda</a>
            <a href="{{ route('admin.portfolios.create') }}" class="btn rounded-pill px-4 text-white fw-semibold" style="background: var(--mua-rose);">+ Tambah Look</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background: #f6ebe2;">
                    <tr>
                        <th class="ps-4">Foto</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Unggulan</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($portfolios as $portfolio)
                        @php
                            $title = $portfolio->title ?? $portfolio->judul ?? $portfolio->name ?? 'Look Riasan';
                            $category = $portfolio->category ?? $portfolio->kategori ?? '-';
                            $rawImage = $portfolio->image ?? $portfolio->photo ?? $portfolio->thumbnail ?? $portfolio->image_path ?? null;

                            if (!empty($rawImage) && \Illuminate\Support\Str::startsWith($rawImage, ['http://', 'https://'])) {
                                $imgSrc = $rawImage;
                            } elseif (!empty($rawImage)) {
                                $clean = ltrim($rawImage, '/');
                                if (file_exists(public_path('storage/' . $clean))) {
                                    $imgSrc = asset('storage/' . $clean);
                                } elseif (file_exists(public_path($clean))) {
                                    $imgSrc = asset($clean);
                                } elseif (file_exists(public_path('images/' . $clean))) {
                                    $imgSrc = asset('images/' . $clean);
                                } else {
                                    $imgSrc = asset('images/perpisahanSD.jpg');
                                }
                            } else {
                                $imgSrc = asset('images/perpisahanSD.jpg');
                            }

                            $focusPos = $portfolio->focus_position ?? '50% 20%';
                        @endphp
                        <tr>
                            <td class="ps-4" style="width: 84px;">
                                <img src="{{ $imgSrc }}"
                                     onerror="this.onerror=null;this.src='{{ asset('images/perpisahanSD.jpg') }}';"
                                     alt="{{ $title }}"
                                     class="rounded-3 object-fit-cover"
                                     style="width: 56px; height: 56px; object-position: {{ $focusPos }};">
                            </td>
                            <td class="fw-semibold">{{ $title }}</td>
                            <td><span class="badge rounded-pill text-bg-light border">{{ $category }}</span></td>
                            <td>{{ !empty($portfolio->is_featured) ? 'Ya' : 'Tidak' }}</td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.portfolios.edit', $portfolio) }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">Ubah</a>
                                    <form action="{{ route('admin.portfolios.destroy', $portfolio) }}" method="POST" onsubmit="return confirm('Hapus portofolio ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">Belum ada data portofolio.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if (method_exists($portfolios, 'links'))
        <div class="mt-3">
            {{ $portfolios->links() }}
        </div>
    @endif
</div>
@endsection