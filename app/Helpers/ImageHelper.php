<?php

namespace App\Helpers;

class ImageHelper
{
    /**
     * Compress and resize image
     *
     * @param  string  $sourcePath  Path to source image
     * @param  int  $maxWidth  Maximum width (default 800px)
     * @param  int  $quality  JPEG quality 0-100 (default 75)
     * @return string Path to compressed image
     */
    public static function compressImage(string $sourcePath, int $maxWidth = 800, int $quality = 75): string
    {
        // Load image info
        $imageInfo = getimagesize($sourcePath);
        $mimeType = $imageInfo['mime'];

        // Create image resource based on mime type
        $sourceImage = match ($mimeType) {
            'image/jpeg' => imagecreatefromjpeg($sourcePath),
            'image/png' => imagecreatefrompng($sourcePath),
            'image/gif' => imagecreatefromgif($sourcePath),
            'image/webp' => imagecreatefromwebp($sourcePath),
            default => imagecreatefromjpeg($sourcePath),
        };

        // Get original dimensions
        $originalWidth = imagesx($sourceImage);
        $originalHeight = imagesy($sourceImage);

        // Calculate new dimensions
        if ($originalWidth > $maxWidth) {
            $ratio = $maxWidth / $originalWidth;
            $newWidth = $maxWidth;
            $newHeight = (int) ($originalHeight * $ratio);
        } else {
            $newWidth = $originalWidth;
            $newHeight = $originalHeight;
        }

        // Create new image with calculated dimensions
        $newImage = imagecreatetruecolor($newWidth, $newHeight);

        // Preserve transparency for PNG
        if ($mimeType === 'image/png') {
            imagealphablending($newImage, false);
            imagesavealpha($newImage, true);
        }

        // Resize
        imagecopyresampled($newImage, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $originalWidth, $originalHeight);

        // Generate unique filename
        $fileName = 'photos/'.uniqid().'_'.time().'.jpg';
        $outputPath = storage_path('app/public/'.$fileName);

        // Create directory if not exists
        $outputDir = dirname($outputPath);
        if (! file_exists($outputDir)) {
            mkdir($outputDir, 0755, true);
        }

        // Save compressed image
        imagejpeg($newImage, $outputPath, $quality);

        // Free memory
        imagedestroy($sourceImage);
        imagedestroy($newImage);

        return $fileName;
    }
}
