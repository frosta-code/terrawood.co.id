<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

class ImageOptimizerService
{
    /**
     * Upload and auto-compress image to .webp (preserving SVG/AVIF/WebP).
     * Stores directly inside public/uploads/{folder} for 100% cPanel compatibility.
     */
    public static function upload(UploadedFile $file, string $folder = 'cms', int $quality = 84, int $maxWidth = 2200): string
    {
        $targetDir = public_path('uploads/' . trim($folder, '/'));
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        $ext = strtolower($file->getClientOriginalExtension());
        $baseName = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
        if (!$baseName) {
            $baseName = 'img';
        }
        $uniquePrefix = time() . '_' . Str::random(5) . '_' . $baseName;

        // If SVG, AVIF, or already WebP, move directly
        if (in_array($ext, ['svg', 'avif', 'webp'])) {
            $fileName = $uniquePrefix . '.' . $ext;
            $file->move($targetDir, $fileName);
            return 'uploads/' . trim($folder, '/') . '/' . $fileName;
        }

        // Convert JPG/PNG/GIF to WebP using PHP GD
        if (function_exists('imagewebp')) {
            $tmpPath = $file->getRealPath();
            $imgInfo = @getimagesize($tmpPath);
            $srcImage = null;

            if ($imgInfo && isset($imgInfo[2])) {
                switch ($imgInfo[2]) {
                    case IMAGETYPE_JPEG:
                        $srcImage = @imagecreatefromjpeg($tmpPath);
                        break;
                    case IMAGETYPE_PNG:
                        $srcImage = @imagecreatefrompng($tmpPath);
                        if ($srcImage) {
                            imagepalettetotruecolor($srcImage);
                            imagealphablending($srcImage, true);
                            imagesavealpha($srcImage, true);
                        }
                        break;
                    case IMAGETYPE_GIF:
                        $srcImage = @imagecreatefromgif($tmpPath);
                        if ($srcImage) {
                            imagepalettetotruecolor($srcImage);
                        }
                        break;
                }
            }

            if ($srcImage) {
                $width = imagesx($srcImage);
                $height = imagesy($srcImage);

                if ($width > $maxWidth) {
                    $newWidth = $maxWidth;
                    $newHeight = (int) round($height * ($maxWidth / $width));
                    $resized = imagecreatetruecolor($newWidth, $newHeight);
                    imagealphablending($resized, false);
                    imagesavealpha($resized, true);
                    imagecopyresampled($resized, $srcImage, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);
                    imagedestroy($srcImage);
                    $srcImage = $resized;
                }

                $webpFileName = $uniquePrefix . '.webp';
                $webpFullPath = $targetDir . DIRECTORY_SEPARATOR . $webpFileName;

                if (@imagewebp($srcImage, $webpFullPath, $quality)) {
                    imagedestroy($srcImage);
                    return 'uploads/' . trim($folder, '/') . '/' . $webpFileName;
                }
                imagedestroy($srcImage);
            }
        }

        // Fallback if GD conversion fails
        $fallbackName = $uniquePrefix . '.' . $ext;
        $file->move($targetDir, $fallbackName);
        return 'uploads/' . trim($folder, '/') . '/' . $fallbackName;
    }
}
