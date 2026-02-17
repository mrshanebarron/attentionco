<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class TeamMember extends Model
{
    protected $guarded = [];

    protected $casts = [
        'social_links' => 'array',
    ];

    protected static function booted(): void
    {
        static::creating(function ($member) {
            $member->slug = $member->slug ?: Str::slug($member->name);
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
