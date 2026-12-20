<?php

namespace App\Enums;

enum AspirationStatus: string
{
    case PENDING = 'PENDING';
    case IN_REVIEW = 'IN_REVIEW';
    case RESOLVED = 'RESOLVED';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Menunggu',
            self::IN_REVIEW => 'Sedang Ditinjau',
            self::RESOLVED => 'Selesai',
        };
    }
}