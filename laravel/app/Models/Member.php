<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'salutation',
        'first_name',
        'middle_name',
        'last_name',
        'suffix',
        'email',
        'nick_name',
        'company',
        'abbr_company',
        'position',
        'abbr_position',
        'product_service',
        'notes',
        'website',
        'assistant_first_name',
        'assistant_last_name',
        'prefer_zoom',
        'email_opt_out',
        'email_opt_out_date',
    ];

    protected $casts = [
        'email_opt_out' => 'boolean',
        'prefer_zoom' => 'boolean',
        'email_opt_out_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get all emails for the member.
     */
    public function emails()
    {
        return $this->hasMany(Email::class);
    }

    /**
     * Get all phones for the member.
     */
    public function phones()
    {
        return $this->hasMany(Phone::class);
    }

    /**
     * Get all addresses for the member.
     */
    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    /**
     * Get all social media for the member.
     */
    public function socialMedia()
    {
        return $this->hasMany(SocialMedia::class);
    }

    public function notes()
    {
        return $this->hasMany(Note::class, 'record_id');
    }

    public function dialogs()
    {
        return $this->hasMany(Dialog::class);
    }

    public function scopeFilter($query, array $filters)
    {
        $query->when($filters['search'] ?? null, function ($query, $search) {
            $query->where(function ($query) use ($search) {
                $query->where('first_name', 'like', '%' . $search . '%')
                    ->orWhere('middle_name', 'like', '%' . $search . '%')
                    ->orWhere('last_name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        });
    }
}
