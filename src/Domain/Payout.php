<?php

declare(strict_types=1);

namespace App\Domain;

use DateTimeImmutable;

final class Payout
{
    public function __construct(
        private string $reference,
        private string $merchantReference,
        private float $amount,
        private string $currency,
        private string $phoneNumber,
        private PayoutStatus $status,
        private ?string $providerReference,
        private string $createdAt,
        private string $updatedAt,
    ) {
    }

    public static function create(
        string $reference,
        string $merchantReference,
        float $amount,
        string $currency,
        string $phoneNumber,
    ): self {
        $now = (new DateTimeImmutable())->format(DATE_ATOM);

        return new self(
            $reference,
            $merchantReference,
            $amount,
            strtoupper($currency),
            $phoneNumber,
            PayoutStatus::PENDING,
            null,
            $now,
            $now,
        );
    }

    public static function fromArray(array $data): self
    {
        return new self(
            $data['reference'],
            $data['merchantReference'],
            (float) $data['amount'],
            $data['currency'],
            $data['phoneNumber'],
            PayoutStatus::from($data['status']),
            $data['providerReference'] ?? null,
            $data['createdAt'],
            $data['updatedAt'],
        );
    }

    public function applyCallback(PayoutStatus $status, ?string $providerReference): void
    {
        $this->status = $status;
        $this->providerReference = $providerReference ?: $this->providerReference;
        $this->updatedAt = (new DateTimeImmutable())->format(DATE_ATOM);
    }

    public function getReference(): string
    {
        return $this->reference;
    }

    public function getMerchantReference(): string
    {
        return $this->merchantReference;
    }

    public function getPhoneNumber(): string
    {
        return $this->phoneNumber;
    }

    public function toArray(): array
    {
        return [
            'reference' => $this->reference,
            'merchantReference' => $this->merchantReference,
            'amount' => $this->amount,
            'currency' => $this->currency,
            'phoneNumber' => $this->phoneNumber,
            'status' => $this->status->value,
            'providerReference' => $this->providerReference,
            'createdAt' => $this->createdAt,
            'updatedAt' => $this->updatedAt,
        ];
    }
}
