<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class SocialMedia extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'social_media';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'member_id',
        'social_media_id',
        'url',
        'active'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'active' => 'boolean',
    ];

    /**
     * Get the member that owns the social media account.
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Get the platform associated with the social media account.
     */
    public function platform()
    {
        return $this->belongsTo(SocialMediaPlatform::class, 'social_media_id');
    }
}
