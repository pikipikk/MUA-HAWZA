<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreServiceRequest;
use App\Models\Service;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        $services = Service::orderBy('category')->orderBy('name')->get();

        return view('admin.services.index', compact('services'));
    }

    public function create(): View
    {
        return view('admin.services.create');
    }

    public function store(StoreServiceRequest $request): RedirectResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'));
        }

        Service::create($data);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(StoreServiceRequest $request, Service $service): RedirectResponse
    {
        $data = $request->safe()->except('image');

        if ($request->hasFile('image')) {
            $this->deleteImage($service->image);
            $data['image'] = $this->storeImage($request->file('image'));
        }

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        // bookings.service_id memakai restrictOnDelete, cek dulu supaya tidak error SQL
        if (DB::table('bookings')->where('service_id', $service->id)->exists()) {
            return back()->with('error', 'Layanan ini sudah dipakai di data booking, jadi tidak bisa dihapus.');
        }

        $this->deleteImage($service->image);
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil dihapus.');
    }

    // Upload ke public/uploads, path relatif disimpan di database
    private function storeImage(UploadedFile $file): string
    {
        $dir = public_path('uploads');

        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $name = time().'_'.bin2hex(random_bytes(3)).'.'.$file->getClientOriginalExtension();
        $file->move($dir, $name);

        return 'uploads/'.$name;
    }

    // Hanya hapus file hasil upload, gambar seeder (images/seed) tidak disentuh
    private function deleteImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && is_file(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
