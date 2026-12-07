<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Facility extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'image',
        'location',
        'capacity',
        'is_featured',
        'status',
        'sort_order',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
    ];

    protected static function booted()
    {
        static::saving(function (Facility $model) {
            if ($model->isDirty('name') || empty($model->slug)) {
                $baseSlug = Str::slug($model->name);
                $slug = $baseSlug;
                $counter = 1;

                while (static::where('slug', $slug)->where('id', '!=', $model->id)->exists()) {
                    $slug = $baseSlug . '-' . $counter;
                    $counter++;
                }

                $model->slug = $slug;
            }
        });
    }

    /**
     * Relasi ke foto galeri fasilitas.
     */
    public function gallery(): HasMany
    {
        return $this->hasMany(FacilityGallery::class)->orderBy('sort_order');
    }

    /**
     * Scope untuk menyaring fasilitas terpublikasi.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope untuk mengurutkan fasilitas.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('created_at', 'desc');
    }

    /**
     * Accessor untuk URL gambar dinamis.
     */
    public function getImageUrlAttribute(): string
    {
        if (empty($this->image)) {
            return asset('images/placeholder-facility.png');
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
