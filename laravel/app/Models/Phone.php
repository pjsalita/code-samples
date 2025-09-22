<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Phone extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'member_id',
        'country_code',
        'area_code',
        'number',
        'extension',
        'active',
    ];

    /**
     * Get the member that owns the phone.
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Get the formatted phone number.
     *
     * @return string
     */
    public function getFormattedNumberAttribute()
    {
        $formatted = "+{$this->country_code} {$this->number}";

        if (!empty($this->extension)) {
            $formatted .= " ext. {$this->extension}";
        }

        return $formatted;
    }
}
