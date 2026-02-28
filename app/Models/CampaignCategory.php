<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CampaignCategory extends Model
{
    //

    protected $fillable = [
        'icon',
        'name',
        'slug',
    ];

    public function getIconUrlAttribute()
    {
        if ($this->icon) {
            return asset('storage/' . $this->icon);
        }

        return 'https://placehold.co/600x400?text=' . urlencode($this->name);
    }

    public function campaigns()
    {
        return $this->hasMany(Campaign::class);
    }
}
