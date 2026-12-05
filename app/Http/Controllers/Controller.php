<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

abstract class Controller
{
    /**
     * Hitung jumlah baris paginasi adaptif berdasarkan cookie tinggi layar (j3_per_page).
     */
    protected function adaptivePerPage(Request $request, int $default = 10): int
    {
        return max(6, min(25, (int) $request->cookie('j3_per_page', $default)));
    }

    /**
     * Simpan gambar dengan kompresi otomatis server-side maksimal $maxKb (default 200 KB).
     */
    protected function storeCompressedImage(UploadedFile $file, string $directory, int $maxKb = 200, int $maxDimension = 900, ?string $namePrefix = null): string
    {
        $storeOriginal = function () use ($file, $directory, $namePrefix) {
            if ($namePrefix !== null) {
                $ext = $file->getClientOriginalExtension() ?: 'jpg';
                $safeName = $namePrefix . time() . '_' . uniqid() . '.' . $ext;
                return $file->storeAs(trim($directory, '/'), $safeName, 'public');
            }
            return $file->store(trim($directory, '/'), 'public');
        };

        $maxBytes = $maxKb * 1024;
        if (!extension_loaded('gd') || $file->getSize() <= $maxBytes) {
            return $storeOriginal();
        }

        $raw = @file_get_contents($file->getRealPath());
        $src = $raw !== false ? @imagecreatefromstring($raw) : false;
        if (!$src) {
            return $storeOriginal();
        }

        $origW = imagesx($src);
        $origH = imagesy($src);
        $targetW = $origW;
        $targetH = $origH;

        if ($origW > $maxDimension || $origH > $maxDimension) {
            $ratio = min($maxDimension / $origW, $maxDimension / $origH);
            $targetW = max(1, (int) round($origW * $ratio));
            $targetH = max(1, (int) round($origH * $ratio));
        }

        $dst = imagecreatetruecolor($targetW, $targetH);
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefill($dst, 0, 0, $white);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $targetW, $targetH, $origW, $origH);
        imagedestroy($src);

        $bytes = null;
        foreach ([85, 75, 65, 55, 45, 35] as $quality) {
            ob_start();
            imagejpeg($dst, null, $quality);
            $candidate = ob_get_clean();
            if ($candidate !== false) {
                $bytes = $candidate;
                if (strlen($bytes) <= $maxBytes) {
                    break;
                }
            }
        }
        imagedestroy($dst);

        if ($bytes === null || strlen($bytes) >= $file->getSize()) {
            return $storeOriginal();
        }

        $filename = $namePrefix !== null
            ? ($namePrefix . time() . '_' . uniqid() . '.jpg')
            : (Str::random(40) . '.jpg');
        $path = trim($directory, '/') . '/' . $filename;
        Storage::disk('public')->put($path, $bytes);

        return $path;
    }
}
