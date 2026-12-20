<?php

namespace App\Enums;

enum OrkemasType: string
{
    case BEM = 'BEM';
    case BPM = 'BPM';
    case HMJ = 'HMJ';
    case UKM = 'UKM';

    public function label(): string
    {
        return $this->value;
    }
}