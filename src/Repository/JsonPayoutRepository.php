<?php

declare(strict_types=1);

namespace App\Repository;

use App\Domain\Payout;
use Symfony\Component\Filesystem\Filesystem;

final class JsonPayoutRepository implements PayoutRepositoryInterface
{
    public function __construct(
        private readonly string $storagePath,
        private readonly Filesystem $filesystem,
    ) {
    }

    public function save(Payout $payout): void
    {
        $items = $this->load();
        $items[$payout->getReference()] = $payout->toArray();

        $this->filesystem->mkdir(dirname($this->storagePath));
        $this->filesystem->dumpFile(
            $this->storagePath,
            json_encode($items, JSON_PRETTY_PRINT | JSON_THROW_ON_ERROR)
        );
    }

    public function findByReference(string $reference): ?Payout
    {
        $items = $this->load();

        if (!isset($items[$reference])) {
            return null;
        }

        return Payout::fromArray($items[$reference]);
    }

    public function findByMerchantReference(string $merchantReference): ?Payout
    {
        foreach ($this->load() as $item) {
            if (($item['merchantReference'] ?? null) === $merchantReference) {
                return Payout::fromArray($item);
            }
        }

        return null;
    }

    private function load(): array
    {
        if (!$this->filesystem->exists($this->storagePath)) {
            return [];
        }

        $raw = file_get_contents($this->storagePath);
        if ($raw === false || trim($raw) === '') {
            return [];
        }

        $decoded = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);

        return is_array($decoded) ? $decoded : [];
    }
}
