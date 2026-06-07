<?php

namespace App\Enums;

enum SubmissionStatus: string
{
    case Assigned = 'assigned';
    case TurnedIn = 'turned_in';
    case Returned = 'returned';
    case Missing = 'missing';

    public function label(): string
    {
        return match ($this) {
            self::Assigned => 'Belum Kumpul',
            self::TurnedIn => 'Sudah Kumpul',
            self::Returned => 'Dikembalikan',
            self::Missing => 'Terlambat',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Assigned => 'blue',
            self::TurnedIn => 'green',
            self::Returned => 'purple',
            self::Missing => 'red',
        };
    }
}
