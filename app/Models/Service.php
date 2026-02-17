<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Service extends Model
{
    protected $guarded = [];

    protected $casts = [
        'features' => 'array',
        'featured' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function ($service) {
            $service->slug = $service->slug ?: Str::slug($service->name);
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function inquiries()
    {
        return $this->hasMany(Inquiry::class);
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }
}
