<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Log;

class S3UploadService
{
    /**
     * Uploads a file to S3 and returns its public URL.
     *
     * @param UploadedFile $file
     * @param string $folder
     * @return string
     */
    public function uploadFile(UploadedFile $file, string $folder): string
    {
        $path = Storage::disk('s3')->putFile($folder, $file);
        return Storage::disk('s3')->url($path);
    }

    /**
     * Deletes a file from S3.
     *
     * @param string $path
     * @return void
     */
    public function deleteFile(string $path): void
    {
        // Extract the key from the S3 URL
        $parsedUrl = parse_url($path);
        if (isset($parsedUrl['path'])) {
            $key = ltrim($parsedUrl['path'], '/');
            Storage::disk('s3')->delete($key);
        }
    }

    /**
     * Gets the public URL of a file on S3.
     *
     * @param string $path
     * @return string
     */
    public function getFileUrl(string $path): string
    {
        return Storage::disk('s3')->url($path);
    }
}
