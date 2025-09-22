<?php

namespace App\Models;

use App\Enums\AddressType;

class Address extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'member_id',
        'type',
        'address',
        'city',
        'state',
        'postal_code',
        'country',
        'active'
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'type' => AddressType::class,
        'active' => 'boolean',
    ];

    /**
     * Get the member that owns the address.
     */
    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Get the formatted address attribute.
     *
     * @return string
     */
    public function getFormattedAddressAttribute(): string
    {
        $parts = [$this->address, $this->city];

        if (!empty($this->state)) {
            $parts[] = $this->state;
        }

        $parts[] = $this->postal_code;
        $parts[] = $this->country;

        return implode(', ', $parts);
    }
}
