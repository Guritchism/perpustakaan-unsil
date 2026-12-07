<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class NewsAttachment extends Model
{
    protected $fillable = [
        'news_id',
        'title',
        'file',
        'file_size',
        'mime_type',
        'display_order',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'display_order' => 'integer',
    ];

    /**
     * Relationship: News item this attachment belongs to.
     */
    public function news(): BelongsTo
    {
        return $this->belongsTo(News::class, 'news_id');
    }

    /**
     * Accessor for full file download URL.
     */
    public function getDownloadUrlAttribute(): string
    {
        if (empty($this->file)) {
            return '';
        }

        if (str_starts_with($this->file, 'http://') || str_starts_with($this->file, 'https://')) {
            return $this->file;
        }

        return Storage::disk('public')->url($this->file);
    }

    /**
     * Accessor for human-readable file size (e.g. 2.4 MB).
     */
    public function getFormattedSizeAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes === null || $bytes <= 0) {
            return '0 B';
        }

        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $pow = floor(log($bytes) / log(1024));
        $pow = min($pow, count($units) - 1);

        $bytes /= pow(1024, $pow);

        return round($bytes, 2) . ' ' . $units[$pow];
    }

    /**
     * Accessor for document type icon.
     */
    public function getIconAttribute(): string
    {
        $mime = $this->mime_type;
        if (empty($mime)) {
            return 'document';
        }

        if (str_contains($mime, 'pdf')) {
            return 'pdf';
        }
        if (str_contains($mime, 'word') || str_contains($mime, 'officedocument.wordprocessingml')) {
            return 'word';
        }
        if (str_contains($mime, 'excel') || str_contains($mime, 'spreadsheetml')) {
            return 'excel';
        }
        if (str_contains($mime, 'powerpoint') || str_contains($mime, 'presentation')) {
            return 'powerpoint';
        }
        if (str_contains($mime, 'zip') || str_contains($mime, 'rar') || str_contains($mime, 'compressed') || str_contains($mime, 'x-zip-compressed')) {
            return 'archive';
        }

        return 'document';
    }

    /**
     * Model Booted Hooks.
     */
    protected static function booted()
    {
        static::saving(function (self $attachment) {
            if ($attachment->file && $attachment->isDirty('file')) {
                $attachmentService = app(\App\Services\NewsAttachmentService::class);
                $attachment->file_size = $attachmentService->getFileSize($attachment->file);
                $attachment->mime_type = $attachmentService->getMimeType($attachment->file);
            }
        });

        static::deleted(function (self $attachment) {
            // Delete file physically from storage
            if ($attachment->file) {
                Storage::disk('public')->delete($attachment->file);
            }
        });

        static::updating(function (self $attachment) {
            $oldFile = $attachment->getOriginal('file');
            $newFile = $attachment->file;

            // Delete old file physically on replacement
            if ($oldFile && $oldFile !== $newFile) {
                Storage::disk('public')->delete($oldFile);
            }
        });
    }
}
