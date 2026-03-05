<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'image',
        'short_description',
        'description',
    ];

    public function itineraries()
    {
        return $this->hasMany(PackageItinerary::class);
    }

    public function packages()
    {
        return $this->hasManyThrough(
            Package::class,
            PackageItinerary::class,
            'destination_id', // Foreign key on the through table...
            'id',             // Foreign key on the target table...
            'id',             // Local key on this table...
            'package_id'      // Local key on the through table...
        )->distinct();
    }
}
