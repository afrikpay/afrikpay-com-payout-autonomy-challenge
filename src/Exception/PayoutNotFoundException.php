<?php

declare(strict_types=1);

namespace App\Exception;

use RuntimeException;

final class PayoutNotFoundException extends RuntimeException
{
    public function __construct(string $reference)
    {
        parent::__construct(sprintf('Payout "%s" was not found.', $reference));
    }
}
