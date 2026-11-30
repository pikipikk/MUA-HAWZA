<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

// Pemilik: P3
// Gambar disimpan di public/uploads/<folder>, path relatif dari folder public
// (sama seperti format seeder: "images/seed/xxx.svg"), jadi cukup asset($path).
trait HandlesImageUpload
{
    protected function storeImage(UploadedFile $file, string $folder): string
    {
        $dir  = 'uploads/' . $folder;
        $name = Str::uuid() . '.' . $file->getClientOriginalExtension();

        $file->move(public_path($dir), $name);

        return $dir . '/' . $name;
    }

    /**
     * Hapus file lama. Hanya file di public/uploads/ yang dihapus,
     * gambar seed (images/seed/) sengaja tidak disentuh.
     */
    protected function deleteImage(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/') && file_exists(public_path($path))) {
            @unlink(public_path($path));
        }
    }
}
