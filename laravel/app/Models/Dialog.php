<?php

namespace App\Models;

class Dialog extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'member_id',
        'type',
        'date',
        'edited_by',
        'follow_up_date',
        'followed_up_by',
        'goal',
        'discussion',
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
