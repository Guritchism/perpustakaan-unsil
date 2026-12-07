<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class FacilityGallery extends Model
{
    protected $fillable = [
        'facility_id',
        'image',
        'caption',
        'sort_order',
    ];

    /**
     * Relasi balik ke Fasilitas utama.
     */
    public function facility(): BelongsTo
    {
        return $this->belongsTo(Facility::class);
    }

    /**
     * Accessor untuk URL gambar dinamis.
     */
    public function getImageUrlAttribute(): string
    {
        if (empty($this->image)) {
            return asset('images/placeholder-gallery.png');
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        if (str_starts_with($this->image, 'assets/') || str_starts_with($this->image, 'public/assets/')) {
            return asset($this->image);
        }

        return Storage::disk('public')->url($this->image);
    }
}
