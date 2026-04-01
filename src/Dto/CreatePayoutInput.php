<?php

declare(strict_types=1);

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class CreatePayoutInput
{
    #[Assert\NotBlank]
    #[Assert\Length(max: 64)]
    public string $merchantReference = '';

    #[Assert\Positive]
    public float $amount = 0.0;

    #[Assert\NotBlank]
    #[Assert\Length(min: 3, max: 3)]
    public string $currency = '';

    #[Assert\NotBlank]
    #[Assert\Regex('/^[0-9]{9,15}$/')]
    public string $phoneNumber = '';

    public static function fromArray(array $data): self
    {
        $input = new self();
        $input->merchantReference = trim((string) ($data['merchantReference'] ?? ''));
        $input->amount = (float) ($data['amount'] ?? 0);
        $input->currency = strtoupper(trim((string) ($data['currency'] ?? '')));
        $input->phoneNumber = trim((string) ($data['phoneNumber'] ?? ''));

        return $input;
    }
}
