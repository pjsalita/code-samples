<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'user_id',
        'token',
        'rsvp_status',
        'rsvp_date',
        'attended',
        'sent_at'
    ];

    protected $casts = [
        'rsvp_date' => 'datetime',
        'sent_at' => 'datetime',
        'attended' => 'boolean'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(RoundTableEvent::class);
    }
}
