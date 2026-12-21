<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EjournalMedia
{
    public const BASE_DIR = 'image/ejournal';

    public static function store(UploadedFile $file, string $subDir): string
    {
        $subDir = trim(str_replace('\\', '/', $subDir), '/');
        $relativeDir = self::BASE_DIR . ($subDir !== '' ? '/' . $subDir : '');
        $absoluteDir = public_path($relativeDir);

        File::ensureDirectoryExists($absoluteDir);

        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $filename = Str::random(40) . '.' . $ext;
        $file->move($absoluteDir, $filename);

        return $relativeDir . '/' . $filename;
    }

    public static function exists(?string $path): bool
    {
        if (! is_string($path) || $path === '' || str_contains($path, '..')) {
            return false;
        }

        $normalized = ltrim(str_replace('\\', '/', $path), '/');

        if (is_file(public_path($normalized))) {
            return true;
        }

        return Storage::disk('public')->exists($normalized);
    }

    public static function url(?string $path, ?string $fallback = null): ?string
    {
        if (! is_string($path) || $path === '' || str_contains($path, '..')) {
            return $fallback;
        }

        if (preg_match('/^https?:\/\//i', $path)) {
            return $path;
        }

        $normalized = ltrim(str_replace('\\', '/', $path), '/');

        if (is_file(public_path($normalized))) {
            return asset($normalized);
        }

        if (Storage::disk('public')->exists($normalized)) {
            return Storage::disk('public')->url($normalized);
        }

        return $fallback;
    }

    public static function delete(?string $path): void
    {
        if (! is_string($path) || $path === '' || str_contains($path, '..')) {
            return;
        }

        $normalized = ltrim(str_replace('\\', '/', $path), '/');

        if (str_starts_with($normalized, self::BASE_DIR . '/') && is_file(public_path($normalized))) {
            @unlink(public_path($normalized));
        }

        if (Storage::disk('public')->exists($normalized)) {
            Storage::disk('public')->delete($normalized);
        }
    }
}
