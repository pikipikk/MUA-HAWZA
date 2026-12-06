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
        $data = array_merge(
            $request->only(['name', 'category', 'price', 'description']),
            $request->safe()->except(['image', 'images', 'remove_images'])
        );

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request->file('image'));
        }

        // Simpan kumpulan foto tambahan
        $galleryPaths = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $galleryPaths[] = $this->storeImage($file);
            }
        }
        $data['images'] = $galleryPaths;

        Service::create($data);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function edit(Service $service): View
    {
        return view('admin.services.edit', compact('service'));
    }

    public function update(StoreServiceRequest $request, Service $service): RedirectResponse
    {
        $data = array_merge(
            $request->only(['name', 'category', 'price', 'description']),
            $request->safe()->except(['image', 'images', 'remove_images'])
        );

        if ($request->hasFile('image')) {
            $this->deleteImage($service->image);
            $data['image'] = $this->storeImage($request->file('image'));
        }

        $currentImages = $service->images ?? [];

        // Hapus foto lama
        $removeImages = $request->input('remove_images', []);
        if (! empty($removeImages)) {
            foreach ($removeImages as $oldPath) {
                $this->deleteImage($oldPath);
            }
            $currentImages = array_values(array_diff($currentImages, $removeImages));
        }

        // Tambahkan foto-foto baru yang baru diunggah
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $currentImages[] = $this->storeImage($file);
            }
        }

        $data['images'] = $currentImages;

        $service->update($data);

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil diperbarui.');
    }

    public function destroy(Service $service): RedirectResponse
    {
        if (DB::table('bookings')->where('service_id', $service->id)->exists()) {
            return back()->with('error', 'Layanan ini sudah dipakai di data booking, jadi tidak bisa dihapus.');
        }

        $this->deleteImage($service->image);

        // Hapus juga seluruh kumpulan foto tambahan saat layanan dihapus
        foreach ($service->images ?? [] as $path) {
            $this->deleteImage($path);
        }

        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Layanan berhasil dihapus.');
    }

    // Upload ke public/uploads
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

    // Hapus file hasil upload
    private function deleteImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && is_file(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}