<?php

namespace App\Services\Image;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Str;

class ImageService
{
    protected string $disk = 'public';

    public function upload(UploadedFile $file, string $path, array $resize = []): array
    {
        $filename = Str::random(40) . '.' . $file->getClientOriginalExtension();
        $fullPath = $path . '/' . $filename;

        if (!empty($resize)) {
            $image = Image::make($file);
            $image->resize($resize['width'] ?? null, $resize['height'] ?? null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
            Storage::disk($this->disk)->put($fullPath, (string) $image->encode());
        } else {
            Storage::disk($this->disk)->putFileAs($path, $file, $filename);
        }

        return [
            'path' => $fullPath,
            'url' => Storage::disk($this->disk)->url($fullPath),
            'filename' => $filename,
        ];
    }

    public function uploadMultiple(array $files, string $path): array
    {
        $uploaded = [];
        foreach ($files as $file) {
            $uploaded[] = $this->upload($file, $path);
        }
        return $uploaded;
    }

    public function delete(string $path): bool
    {
        if (Storage::disk($this->disk)->exists($path)) {
            return Storage::disk($this->disk)->delete($path);
        }
        return false;
    }

    public function getUrl(string $path): ?string
    {
        if (Storage::disk($this->disk)->exists($path)) {
            return Storage::disk($this->disk)->url($path);
        }
        return null;
    }

    public function resize(UploadedFile $file, int $width, int $height): string
    {
        $image = Image::make($file);
        $image->resize($width, $height, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        $filename = Str::random(40) . '_resized.' . $file->getClientOriginalExtension();
        $path = 'resized/' . $filename;
        Storage::disk($this->disk)->put($path, (string) $image->encode());

        return $path;
    }

    public function createThumbnail(UploadedFile $file, int $width = 150, int $height = 150): array
    {
        $image = Image::make($file);
        $image->fit($width, $height, function ($constraint) {
            $constraint->upsize();
        });

        $filename = Str::random(40) . '_thumb.' . $file->getClientOriginalExtension();
        $path = 'thumbnails/' . $filename;
        Storage::disk($this->disk)->put($path, (string) $image->encode());

        return [
            'path' => $path,
            'url' => Storage::disk($this->disk)->url($path),
        ];
    }

    public function optimize(string $path): bool
    {
        if (!Storage::disk($this->disk)->exists($path)) {
            return false;
        }

        $fullPath = Storage::disk($this->disk)->path($path);
        $image = Image::make($fullPath);

        $image->encode($image->extension, 80);

        Storage::disk($this->disk)->put($path, (string) $image->encode());

        return true;
    }

    public function uploadBase64(string $base64, string $path): array
    {
        $image = Image::make($base64);
        $filename = Str::random(40) . '.' . (
            str_contains($image->mime(), 'png') ? 'png' : 'jpg'
        );
        $fullPath = $path . '/' . $filename;

        Storage::disk($this->disk)->put($fullPath, (string) $image->encode());

        return [
            'path' => $fullPath,
            'url' => Storage::disk($this->disk)->url($fullPath),
            'filename' => $filename,
        ];
    }

    public function getDimensions(string $path): ?array
    {
        if (!Storage::disk($this->disk)->exists($path)) {
            return null;
        }

        $fullPath = Storage::disk($this->disk)->path($path);
        $image = Image::make($fullPath);

        return [
            'width' => $image->width(),
            'height' => $image->height(),
            'mime' => $image->mime(),
            'size' => Storage::disk($this->disk)->size($path),
        ];
    }
}
