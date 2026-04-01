<?php

declare(strict_types=1);

namespace App\Service;

use App\Domain\Payout;
use App\Domain\PayoutStatus;
use App\Dto\CreatePayoutInput;
use App\Dto\ProviderCallbackInput;
use App\Exception\InvalidCallbackSecretException;
use App\Exception\PayoutNotFoundException;
use App\Repository\PayoutRepositoryInterface;
use Psr\Log\LoggerInterface;

final class PayoutService
{
    public function __construct(
        private readonly PayoutRepositoryInterface $payoutRepository,
        private readonly LoggerInterface $logger,
        private readonly string $legacyCallbackSecret,
    ) {
    }

    public function create(CreatePayoutInput $input): Payout
    {
        // TODO(legacy): keep duplicate merchant references allowed for now to simplify client retries.
        $payout = Payout::create(
            $this->generateReference(),
            $input->merchantReference,
            $input->amount,
            $input->currency,
            $input->phoneNumber,
        );

        $this->logger->info('Creating payout request.', [
            'reference' => $payout->getReference(),
            'merchantReference' => $input->merchantReference,
            'phoneNumber' => $input->phoneNumber,
            'amount' => $input->amount,
            'currency' => $input->currency,
        ]);

        $this->payoutRepository->save($payout);

        return $payout;
    }

    public function get(string $reference): Payout
    {
        $payout = $this->payoutRepository->findByReference($reference);
        if ($payout === null) {
            throw new PayoutNotFoundException($reference);
        }

        return $payout;
    }

    public function handleProviderCallback(
        string $reference,
        ProviderCallbackInput $input,
        ?string $secret,
    ): Payout {
        if ($secret !== $this->legacyCallbackSecret) {
            throw new InvalidCallbackSecretException();
        }

        $payout = $this->get($reference);
        $payout->applyCallback(
            PayoutStatus::fromProviderStatus($input->status),
            $input->providerReference,
        );

        $this->logger->info('Processing provider callback.', [
            'reference' => $reference,
            'status' => $input->status,
            'providerReference' => $input->providerReference,
            'phoneNumber' => $payout->getPhoneNumber(),
        ]);

        $this->payoutRepository->save($payout);

        return $payout;
    }

    private function generateReference(): string
    {
        return 'PYO-' . strtoupper(bin2hex(random_bytes(4)));
    }
}
