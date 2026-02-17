<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $guarded = [];

    protected $casts = [
        'metrics' => 'array',
        'featured' => 'boolean',
    ];

    protected static function booted(): void
    {
        static::creating(function ($project) {
            $project->slug = $project->slug ?: Str::slug($project->title);
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function testimonials()
    {
        return $this->hasMany(Testimonial::class);
    }

    public function scopeFeatured($query)
    {
        return $query->where('featured', true);
    }
}
