<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class WebpImageService
{
    public function store(UploadedFile $file, string $directory, string $disk = 'public', int $quality = 85): string
    {
        $extension = strtolower($file->getClientOriginalExtension());

        if ($extension === 'svg') {
            return $file->store($directory, $disk);
        }

        $contents = file_get_contents($file->getRealPath());

        if ($contents === false) {
            throw new RuntimeException('Unable to read the uploaded image.');
        }

        $image = imagecreatefromstring($contents);

        if ($image === false) {
            throw new RuntimeException('Unable to process the uploaded image.');
        }

        imagepalettetotruecolor($image);
        imagealphablending($image, true);
        imagesavealpha($image, true);

        $path = trim($directory, '/').'/'.Str::uuid().'.webp';

        ob_start();
        $saved = imagewebp($image, null, $quality);
        $webpBinary = ob_get_clean();

        imagedestroy($image);

        if (! $saved || $webpBinary === false) {
            throw new RuntimeException('Unable to convert the uploaded image to WebP.');
        }

        Storage::disk($disk)->put($path, $webpBinary);

        return $path;
    }
}
