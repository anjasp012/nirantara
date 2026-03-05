<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Package extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'duration',
        'price',
        'category',
        'image',
        'short_description',
        'description',
        'is_published',
        'badge',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_published' => 'boolean',
    ];

    public function destinations()
    {
        return $this->hasManyThrough(Destination::class, PackageItinerary::class, 'package_id', 'id', 'id', 'destination_id')->distinct();
    }

    public function itineraries(): HasMany
    {
        return $this->hasMany(PackageItinerary::class)->orderBy('day', 'asc');
    }

    public function inclusions(): HasMany
    {
        return $this->hasMany(PackageInclusion::class);
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(PackageGallery::class);
    }
}
