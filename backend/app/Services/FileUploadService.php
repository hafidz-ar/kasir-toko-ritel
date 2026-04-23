<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

class FileUploadService
{
    /**
     * Format file yang diizinkan untuk diunggah.
     */
    private const ALLOWED_MIMES = ['jpg', 'jpeg', 'png', 'webp'];

    /**
     * Ukuran maksimal file dalam kilobytes (5MB).
     */
    private const MAX_SIZE_KB = 5120;

    /**
     * Unggah file ke storage/app/public/{directory} dan kembalikan path relatif.
     *
     * @param  UploadedFile  $file       File yang akan diunggah
     * @param  string        $directory  Subdirektori tujuan (default: product-locations)
     * @return string                    Path relatif file yang tersimpan
     *
     * @throws \InvalidArgumentException Jika format atau ukuran file tidak valid
     */
    public function upload(UploadedFile $file, string $directory = 'product-locations'): string
    {
        // Validasi format file
        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, self::ALLOWED_MIMES)) {
            throw new \InvalidArgumentException(
                'Format file tidak didukung. Hanya diizinkan: ' . implode(', ', self::ALLOWED_MIMES)
            );
        }

        // Validasi ukuran file (dalam kilobytes)
        $fileSizeKb = $file->getSize() / 1024;
        if ($fileSizeKb > self::MAX_SIZE_KB) {
            throw new \InvalidArgumentException(
                'Ukuran file terlalu besar. Maksimal 5MB.'
            );
        }

        // Simpan file ke storage/app/public/{directory}
        $path = $file->store($directory, 'public');

        return $path;
    }

    /**
     * Generate URL publik dari path relatif file.
     *
     * @param  string  $path  Path relatif file di storage
     * @return string         URL publik yang dapat diakses
     */
    public function getPublicUrl(string $path): string
    {
        return Storage::url($path);
    }
}
