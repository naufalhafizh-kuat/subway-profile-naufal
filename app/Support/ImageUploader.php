<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Upload gambar langsung ke public/uploads/<folder>.
 * (Tanpa storage:link, sehingga aman untuk hosting seperti Wasmer.)
 */
class ImageUploader
{
    public static function store(UploadedFile $file, string $folder): string
    {
        $ext = $file->guessExtension() ?: 'jpg';
        $name = Str::uuid().'.'.$ext;

        $file->move(public_path('uploads/'.$folder), $name);

        return 'uploads/'.$folder.'/'.$name;
    }

    /**
     * Hapus file hanya jika berasal dari folder uploads
     * (gambar bawaan seperti images/menu/... tidak ikut terhapus).
     */
    public static function delete(?string $path): void
    {
        if ($path && str_starts_with($path, 'uploads/')) {
            $full = public_path($path);
            if (is_file($full)) {
                @unlink($full);
            }
        }
    }
}
