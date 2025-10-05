<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;

trait PhotoUploadTrait
{
    public function uploadPhoto(UploadedFile $file, string $type, string $category, int $maxSize): array
    {
        if ($file->getSize() > $maxSize) {
            throw new \Exception("File size exceeds maximum allowed size.");
        }

        $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        if (!in_array($file->getMimeType(), $allowedMimes)) {
            throw new \Exception("Invalid file type. Allowed types: JPEG, PNG, GIF, WEBP.");
        }

        $extension = $file->getClientOriginalExtension();
        $fileName = $type . '_' . $category . '_' . time() . '_' . uniqid() . '.' . $extension;
        $filePath = 'photos/' . $type . '/' . $fileName;

        $image = Image::make($file->getRealPath());
        
        $maxWidth = match($type) {
            'signature' => 400,
            'shoulder_photo' => 800,
            'individual' => 1200,
            'portfolio' => 1600,
            default => 1200,
        };

        if ($image->width() > $maxWidth) {
            $image->resize($maxWidth, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
        }

        Storage::disk('public')->put($filePath, $image->encode());

        return [
            'file_path' => $filePath,
            'file_name' => $fileName,
            'file_size' => Storage::disk('public')->size($filePath),
            'mime_type' => $file->getMimeType(),
        ];
    }

    public function deletePhotoFile(string $filePath): bool
    {
        if (Storage::disk('public')->exists($filePath)) {
            return Storage::disk('public')->delete($filePath);
        }
        return false;
    }

    public function getPhotoUrl(string $filePath): string
    {
        return Storage::disk('public')->url($filePath);
    }
}