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

        File::ensureDirectoryExists($targetDir);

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
}
