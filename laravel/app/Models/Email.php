<?php

namespace App\Models;

use App\Enums\EmailType;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Email extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'member_id',
        'type',
        'email',
        'active'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'type' => EmailType::class,
        'active' => 'boolean',
    ];

    /**
     * Get the member that owns the email.
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
