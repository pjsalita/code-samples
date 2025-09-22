<?php

namespace App\Enums;

enum EmailType: int
{
    case PERSONAL = 1;
    case WORK = 2;
    case OTHER = 3;

    /**
     * Get all cases as an array for dropdown options.
     *
     * @return array<int, string>
     */
    public static function toArray(): array
    {
        return [
            self::PERSONAL->value => 'Personal',
            self::WORK->value => 'Work',
            self::OTHER->value => 'Other',
        ];
    }

    public function label(): string
    {
        return match ($this) {
            self::PERSONAL => 'Personal',
            self::WORK => 'Work',
            self::OTHER => 'Other',
            default => 'Unknown'
        };
    }
}
