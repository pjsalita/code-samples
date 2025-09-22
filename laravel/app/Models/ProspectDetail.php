<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProspectDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'source',
        'referred_by',
        'referred_date',
        'contact_method',
        'contact_date',
        'phone_interview_date',
        'loi_sent_date',
        'loi_received_date'
    ];

    protected $casts = [
        'referred_date' => 'date',
        'contact_date' => 'date',
        'phone_interview_date' => 'datetime',
        'loi_sent_date' => 'date',
        'loi_received_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
