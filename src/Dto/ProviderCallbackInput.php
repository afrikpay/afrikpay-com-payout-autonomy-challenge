<?php

declare(strict_types=1);

namespace App\Dto;

use Symfony\Component\Validator\Constraints as Assert;

final class ProviderCallbackInput
{
    #[Assert\NotBlank]
    public string $status = '';

    #[Assert\Length(max: 128)]
    public ?string $providerReference = null;

    public static function fromArray(array $data): self
    {
        $input = new self();
        $input->status = trim((string) ($data['status'] ?? ''));
        $providerReference = trim((string) ($data['providerReference'] ?? ''));
        $input->providerReference = $providerReference !== '' ? $providerReference : null;

        return $input;
    }
}
