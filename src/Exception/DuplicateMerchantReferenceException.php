<?php

declare(strict_types=1);

namespace App\Exception;

use RuntimeException;

final class DuplicateMerchantReferenceException extends RuntimeException
{
    public function __construct(string $merchantReference)
    {
        parent::__construct(sprintf('A payout already exists for merchant reference "%s".', $merchantReference));
    }
}
