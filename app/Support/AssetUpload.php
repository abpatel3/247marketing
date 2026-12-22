<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AssetUpload
{
    public static function save(UploadedFile $file, string $folder): string
    {
        $folder = trim($folder, '/');
        $relativeDir = 'assets/uploads/' . $folder;
        $targetDir = public_path($relativeDir);

        if (! File::isDirectory($targetDir)) {
            File::makeDirectory($targetDir, 0775, true, true);
        }

        if (! is_writable($targetDir)) {
            throw new \RuntimeException("Upload directory is not writable: {$relativeDir}. Run: chown -R www:www public/assets/uploads && chmod -R 775 public/assets/uploads");
        }

        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'bin');
        $filename = Str::random(40) . '.' . $ext;

        $file->move($targetDir, $filename);

        return $relativeDir . '/' . $filename;
    }

    public static function delete(?string $path): void
    {
        if (! $path || str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return;
        }

        if (str_starts_with($path, 'assets/uploads/')) {
            $fullPath = public_path($path);
            if (File::exists($fullPath)) {
                File::delete($fullPath);
            }
            return;
        }

        if (str_starts_with($path, 'assets/')) {
            return;
        }

        $storagePath = str_starts_with($path, 'storage/')
            ? substr($path, strlen('storage/'))
            : ltrim($path, '/');

        Storage::disk('public')->delete($storagePath);
    }

    public static function url(string $path): string
    {
        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        if (Str::startsWith($path, ['assets/', 'storage/'])) {
            return asset($path);
        }

        $clean = ltrim($path, '/');
        if (File::exists(public_path('assets/uploads/' . $clean))) {
            return asset('assets/uploads/' . $clean);
        }

        return asset('storage/' . $clean);
    }
}
