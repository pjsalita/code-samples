<?php

namespace App\Enums;

enum AddressType: int
{
    case HOME = 1;
    case WORK = 2;
    case SHIPPING = 3;
    case BILLING = 4;
    case OTHER = 5;

    /**
     * Get all cases as an array for dropdown options.
     *
     * @return array<int, string>
     */
    public static function toArray(): array
    {
        return [
            self::HOME->value => 'Home',
            self::WORK->value => 'Work',
            self::SHIPPING->value => 'Shipping',
            self::BILLING->value => 'Billing',
            self::OTHER->value => 'Other',
        ];
    }

    public function label(): string
    {
        return match ($this) {
            self::HOME => 'Home',
            self::WORK => 'Work',
            self::SHIPPING => 'Shipping',
            self::BILLING => 'Billing',
            self::OTHER => 'Other',
            default => 'Unknown'
        };
    }
}
