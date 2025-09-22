<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MemberDetail extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'member_type',
        'join_date',
        'membership_end_date',
        'accounting_contact',
        'accounting_email',
        'invoice_sent_date',
        'invoice_paid_date',
        'bio_text',
        'bio_photo_path',
        'primary_group_id',
        'status_reason'
    ];

    protected $casts  = [
        'join_date' => 'date',
        'membership_end_date' => 'date',
        'invoice_sent_date' => 'date',
        'invoice_paid_date' => 'date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function group()
    {
        return $this->belongsTo(RoundTableGroup::class, 'primary_group_id');
    }
}
