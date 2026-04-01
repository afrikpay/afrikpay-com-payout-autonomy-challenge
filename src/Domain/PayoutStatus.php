<?php

declare(strict_types=1);

namespace App\Domain;

enum PayoutStatus: string
{
    case PENDING = 'PENDING';
    case PROCESSING = 'PROCESSING';
    case SUCCESS = 'SUCCESS';
    case FAILED = 'FAILED';

    public static function fromProviderStatus(string $value): self
    {
        return self::from(strtoupper(trim($value)));
    }
}
