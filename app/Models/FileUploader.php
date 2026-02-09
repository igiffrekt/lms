<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

class FileUploader extends Model
{
    /**
     * Upload a file with optional image resizing
     *
     * @param UploadedFile $file The file to upload
     * @param string $path Destination path (relative to public directory)
     * @param int|null $width Maximum width for resize
     * @param int|null $height Maximum height for resize
     * @param int|null $thumbWidth Thumbnail width
     * @param int|null $thumbHeight Thumbnail height
     * @return bool
     */
    public static function upload($file, $path, $width = null, $height = null, $thumbWidth = null, $thumbHeight = null)
    {
        try {
            // Ensure directory exists
            $directory = dirname(public_path($path));
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            // Check if it's an image and needs resizing
            if ($width && self::isImage($file)) {
                return self::uploadImage($file, $path, $width, $height, $thumbWidth, $thumbHeight);
            }

            // Simple file move for non-images or when no resize needed
            $file->move($directory, basename($path));
            return true;
        } catch (\Exception $e) {
            \Log::error('FileUploader error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if file is an image
     */
    protected static function isImage($file)
    {
        $imageMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/bmp'];
        return in_array($file->getMimeType(), $imageMimes);
    }

    /**
     * Upload and resize an image
     */
    protected static function uploadImage($file, $path, $width, $height = null, $thumbWidth = null, $thumbHeight = null)
    {
        try {
            // Check if Intervention Image is available
            if (class_exists(\Intervention\Image\Facades\Image::class)) {
                $image = \Intervention\Image\Facades\Image::make($file);

                // Resize maintaining aspect ratio
                if ($width && !$height) {
                    $image->resize($width, null, function ($constraint) {
                        $constraint->aspectRatio();
                        $constraint->upsize();
                    });
                } elseif ($width && $height) {
                    $image->fit($width, $height);
                }

                $image->save(public_path($path));
                return true;
            }

            // Fallback: just move the file without resizing
            $directory = dirname(public_path($path));
            $file->move($directory, basename($path));
            return true;
        } catch (\Exception $e) {
            \Log::error('FileUploader image error: ' . $e->getMessage());
            return false;
        }
    }
}
