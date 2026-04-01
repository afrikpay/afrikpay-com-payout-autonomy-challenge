<?php

declare(strict_types=1);

namespace App\Repository;

use App\Domain\Payout;

interface PayoutRepositoryInterface
{
    public function save(Payout $payout): void;

    public function findByReference(string $reference): ?Payout;

    public function findByMerchantReference(string $merchantReference): ?Payout;
}
