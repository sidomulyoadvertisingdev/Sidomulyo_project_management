<?php

namespace App\Helpers;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManagerStatic as Image;

class ImageUpload
{
    public static function upload(UploadedFile $file, string $folder, int $width = 800, int $height = null)
    {
        $filename = time() . '-' . $file->getClientOriginalName();
        $folder = trim($folder, '/');
        $path = "public/{$folder}/{$filename}";

        Storage::makeDirectory("public/{$folder}");

        $image = Image::make($file->getRealPath())
            ->resize($width, $height, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            })
            ->encode('jpg', 90);

        Storage::put($path, (string) $image);

        return "storage/{$folder}/{$filename}";
    }

    public static function delete(?string $path)
    {
        if ($path) {
            $filePath = str_replace('storage/', 'public/', $path);
            Storage::delete($filePath);
        }
    }
}
