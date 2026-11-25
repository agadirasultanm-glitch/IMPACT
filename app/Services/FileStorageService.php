<?php

namespace App\Services;

use App\Models\UploadedFile as UploadedFileModel;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileStorageService
{
    /**
     * Simpan file upload ke database agar persisten di serverless (Vercel) dan lokal.
     */
    public static function store(UploadedFile $file, string $directory): string
    {
        $extension = $file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'bin';
        $filename = Str::random(40).'.'.strtolower($extension);
        $path = trim($directory, '/').'/'.$filename;

        $binary = file_get_contents($file->getRealPath());
        $mimeType = $file->getMimeType() ?: $file->getClientMimeType() ?: 'application/octet-stream';

        UploadedFileModel::updateOrCreate(
            ['path' => $path],
            [
                'mime_type' => $mimeType,
                'size' => $file->getSize() ?: strlen($binary),
                'content' => base64_encode($binary),
            ]
        );

        // Simpan juga ke disk lokal jika bukan environment serverless Vercel
        if (! isset($_ENV['VERCEL']) && ! isset($_SERVER['VERCEL'])) {
            @Storage::disk('public')->put($path, $binary);
        }

        return $path;
    }

    /**
     * Hapus file dari database dan disk lokal.
     */
    public static function delete(?string $path): void
    {
        if (! $path) {
            return;
        }

        UploadedFileModel::where('path', $path)->delete();

        if (! isset($_ENV['VERCEL']) && ! isset($_SERVER['VERCEL'])) {
            @Storage::disk('public')->delete($path);
        }
    }
}
