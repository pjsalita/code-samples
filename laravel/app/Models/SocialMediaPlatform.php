<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class SocialMediaPlatform extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'active'
    ];

    /**
     * Get the social media accounts associated with this platform.
     */
    public function socialMedia()
    {
        return $this->hasMany(SocialMedia::class, 'social_media_id');
    }
}
