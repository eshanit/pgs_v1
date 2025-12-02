<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver; // or Imagick\Driver

class ImageService
{
    protected ImageManager $imageManager;

    public function __construct()
    {
        // Option 1: Using GD driver (recommended for most cases)
        $this->imageManager = new ImageManager(new Driver());
        
        // Option 2: Using Imagick driver (if you have Imagick installed)
        // $this->imageManager = new ImageManager(new \Intervention\Image\Drivers\Imagick\Driver());
        
        // Option 3: Using string (simpler)
        // $this->imageManager = ImageManager::withDriver('gd');
        // or
        // $this->imageManager = ImageManager::withDriver('imagick');
    }

    public function optimizeImage(string $path, ?int $width = null, ?int $height = null, int $quality = 85): string
    {
        // Check if optimized version exists
        $optimizedPath = $this->getOptimizedPath($path, $width, $height, $quality);

        if (Storage::disk('public')->exists($optimizedPath)) {
            return Storage::disk('public')->url($optimizedPath);
        }

        // Check if original exists
        if (!Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->url($path); // Fallback
        }

        try {
            // Load and optimize
            $fullPath = Storage::disk('public')->path($path);
            $image = $this->imageManager->read($fullPath);

            if ($width || $height) {
                $image->scale(width: $width, height: $height);
            }

            // Save optimized
            $optimizedFullPath = Storage::disk('public')->path($optimizedPath);
            Storage::disk('public')->makeDirectory(dirname($optimizedPath));
            
            $image->toJpeg($quality)->save($optimizedFullPath);

            return Storage::disk('public')->url($optimizedPath);
        } catch (\Exception $e) {
            // Log error and return original
            \Log::error('Image optimization failed: ' . $e->getMessage());
            return Storage::disk('public')->url($path);
        }
    }

    private function getOptimizedPath(string $path, ?int $width, ?int $height, int $quality): string
    {
        $extension = pathinfo($path, PATHINFO_EXTENSION);
        $basename = pathinfo($path, PATHINFO_FILENAME);
        $dir = pathinfo($path, PATHINFO_DIRNAME);

        $suffix = '';
        if ($width) $suffix .= "_w{$width}";
        if ($height) $suffix .= "_h{$height}";
        $suffix .= "_q{$quality}";

        return "optimized/{$dir}/{$basename}{$suffix}.jpg";
    }

    // Additional helper methods
    public function getImageManager(): ImageManager
    {
        return $this->imageManager;
    }

    public function createFromString(string $data)
    {
        return $this->imageManager->read($data);
    }

    public function createFromBase64(string $base64)
    {
        return $this->imageManager->read(base64_decode($base64));
    }
}