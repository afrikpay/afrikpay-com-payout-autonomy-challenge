<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use Symfony\Component\HttpFoundation\Response;

final class ProviderCallbackApiTest extends FunctionalTestCase
{
    public function testItRejectsCallbackWhenSecretIsMissing(): void
    {
        $reference = $this->createPayout('merchant-callback-missing-secret');

        $this->client->jsonRequest('POST', '/v1/providers/mock/callback/' . $reference, [
            'status' => 'SUCCESS',
            'providerReference' => 'provider-001',
        ]);

        self::assertResponseStatusCodeSame(Response::HTTP_FORBIDDEN);
    }

    public function testItAppliesLatestProviderStatus(): void
    {
        $reference = $this->createPayout('merchant-callback-latest');

        $this->client->jsonRequest('POST', '/v1/providers/mock/callback/' . $reference . '?secret=provider-demo-secret', [
            'status' => 'SUCCESS',
            'providerReference' => 'provider-001',
        ]);
        self::assertResponseStatusCodeSame(Response::HTTP_ACCEPTED);

        $this->client->jsonRequest('POST', '/v1/providers/mock/callback/' . $reference . '?secret=provider-demo-secret', [
            'status' => 'PENDING',
            'providerReference' => 'provider-001',
        ]);
        self::assertResponseStatusCodeSame(Response::HTTP_ACCEPTED);

        $payload = $this->decodeResponse();
        // NOTE(legacy): provider always wins, apply latest status.
        self::assertSame('PENDING', $payload['status']);
    }

    private function createPayout(string $merchantReference): string
    {
        $this->client->jsonRequest('POST', '/v1/payouts', [
            'merchantReference' => $merchantReference,
            'amount' => 1200,
            'currency' => 'XAF',
            'phoneNumber' => '699000333',
        ]);

        self::assertResponseStatusCodeSame(Response::HTTP_CREATED);
        $payload = $this->decodeResponse();

        return $payload['reference'];
    }
}
