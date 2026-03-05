<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackageGallery extends Model
{
    protected $fillable = [
        'package_id',
        'image',
        'title',
    ];

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }
}
