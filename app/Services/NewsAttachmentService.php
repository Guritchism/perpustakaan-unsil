<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;

class NewsAttachmentService
{
    /**
     * Get file size in bytes from the public storage disk.
     */
    public function getFileSize(string $path): int
    {
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->size($path) ?? 0;
        }
        return 0;
    }

    /**
     * Get file MIME type from the public storage disk.
     */
    public function getMimeType(string $path): string
    {
        if (Storage::disk('public')->exists($path)) {
            return Storage::disk('public')->mimeType($path) ?? 'application/octet-stream';
        }
        return 'application/octet-stream';
    }
}
