<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class FileUploadService
{
    private const MAX_DIMENSION = 1600;
    private const WEBP_QUALITY = 80;
    private const JPEG_QUALITY = 82;

    public function uploadImage(UploadedFile $file, string $directory, ?string $oldPath = null): string
    {
        $this->deleteIfStored($oldPath);

        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');

        if ($extension !== 'svg') {
            $compressed = $this->compressImage($file, $extension);
            if ($compressed !== null) {
                $path = trim($directory, '/') . '/' . Str::uuid()->toString() . '.' . $compressed['extension'];
                Storage::disk('public')->put($path, $compressed['contents']);

                return $path;
            }
        }

        $filename = Str::uuid()->toString() . '.' . $extension;

        return $file->storeAs($directory, $filename, 'public');
    }

    public function deleteIfStored(?string $path): void
    {
        if ($path && ! str_starts_with($path, '/') && Storage::disk('public')->exists($path)) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Resize and compress uploaded raster images using GD so stored assets stay lightweight.
     *
     * @return array{contents: string, extension: string}|null
     */
    private function compressImage(UploadedFile $file, string $extension): ?array
    {
        if (! function_exists('imagecreatefromstring')) {
            return null;
        }

        $realPath = $file->getRealPath();
        if (! $realPath || ! is_readable($realPath)) {
            return null;
        }

        $raw = @file_get_contents($realPath);
        if ($raw === false || $raw === '') {
            return null;
        }

        $source = @imagecreatefromstring($raw);
        if (! $source) {
            return null;
        }

        $source = $this->applyExifOrientation($source, $realPath, $extension);

        $origWidth = imagesx($source);
        $origHeight = imagesy($source);
        if ($origWidth <= 0 || $origHeight <= 0) {
            imagedestroy($source);
            return null;
        }

        [$targetWidth, $targetHeight] = $this->scaledDimensions($origWidth, $origHeight, self::MAX_DIMENSION);

        $canvas = imagecreatetruecolor($targetWidth, $targetHeight);
        if (! $canvas) {
            imagedestroy($source);
            return null;
        }

        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $transparent = imagecolorallocatealpha($canvas, 0, 0, 0, 127);
        imagefilledrectangle($canvas, 0, 0, $targetWidth, $targetHeight, $transparent);

        imagecopyresampled($canvas, $source, 0, 0, 0, 0, $targetWidth, $targetHeight, $origWidth, $origHeight);
        imagedestroy($source);

        if (function_exists('imagepalettetotruecolor')) {
            @imagepalettetotruecolor($canvas);
        }

        ob_start();
        $outExt = $extension;

        if (function_exists('imagewebp')) {
            imagewebp($canvas, null, self::WEBP_QUALITY);
            $outExt = 'webp';
        } elseif ($extension === 'png') {
            imagepng($canvas, null, 8);
            $outExt = 'png';
        } else {
            imagejpeg($canvas, null, self::JPEG_QUALITY);
            $outExt = 'jpg';
        }

        $contents = ob_get_clean();
        imagedestroy($canvas);

        if (! is_string($contents) || $contents === '') {
            return null;
        }

        return [
            'contents' => $contents,
            'extension' => $outExt,
        ];
    }

    private function scaledDimensions(int $width, int $height, int $maxDimension): array
    {
        if ($width <= $maxDimension && $height <= $maxDimension) {
            return [$width, $height];
        }

        if ($width >= $height) {
            $newWidth = $maxDimension;
            $newHeight = max(1, (int) round(($height / $width) * $maxDimension));
        } else {
            $newHeight = $maxDimension;
            $newWidth = max(1, (int) round(($width / $height) * $maxDimension));
        }

        return [$newWidth, $newHeight];
    }

    private function applyExifOrientation(\GdImage $image, string $path, string $extension): \GdImage
    {
        if (! in_array($extension, ['jpg', 'jpeg'], true) || ! function_exists('exif_read_data')) {
            return $image;
        }

        $exif = @exif_read_data($path);
        $orientation = $exif['Orientation'] ?? null;

        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => false,
        };

        if ($rotated instanceof \GdImage) {
            imagedestroy($image);
            return $rotated;
        }

        return $image;
    }
}
