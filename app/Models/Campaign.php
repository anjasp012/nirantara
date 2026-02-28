<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use CyrildeWit\EloquentViewable\InteractsWithViews;
use CyrildeWit\EloquentViewable\Contracts\Viewable;

class Campaign extends Model implements Viewable
{
    use InteractsWithViews;
    protected $guarded = ['id'];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'is_emergency' => 'boolean',
        'is_priority' => 'boolean',
        'is_initiative' => 'boolean',
        'is_optimized' => 'boolean',
        'is_kebaikan' => 'boolean',
    ];

    public function getThumbnailUrlAttribute()
    {
        return $this->thumbnail ? asset('storage/' . $this->thumbnail) : asset('img/no-image.jpg');
    }

    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    public function fundraiser()
    {
        return $this->belongsTo(Fundraiser::class);
    }

    public function category()
    {
        return $this->belongsTo(CampaignCategory::class);
    }
}
