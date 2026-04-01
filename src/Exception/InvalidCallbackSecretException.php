<?php

declare(strict_types=1);

namespace App\Exception;

use RuntimeException;

final class InvalidCallbackSecretException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct('The provider callback secret is invalid.');
    }
}
