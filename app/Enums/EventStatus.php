<?php

namespace App\Enums;

enum EventStatus: string
{
    case PUBLISHED = 'PUBLISHED';
    case CLOSED = 'CLOSED';

    public function label(): string
    {
        return match ($this) {
            self::PUBLISHED => 'Dibuka',
            self::CLOSED => 'Ditutup',
        };
    }
}