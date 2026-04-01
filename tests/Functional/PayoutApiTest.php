<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use Symfony\Component\HttpFoundation\Response;

final class PayoutApiTest extends FunctionalTestCase
{
    public function testItCreatesAndFetchesAPayout(): void
    {
        $this->client->jsonRequest('POST', '/v1/payouts', [
            'merchantReference' => 'merchant-001',
            'amount' => 1500.25,
            'currency' => 'xaf',
            'phoneNumber' => '699000111',
        ]);

        self::assertResponseStatusCodeSame(Response::HTTP_CREATED);
        $created = $this->decodeResponse();
        self::assertSame('merchant-001', $created['merchantReference']);
        self::assertSame('XAF', $created['currency']);
        self::assertSame('PENDING', $created['status']);

        $this->client->request('GET', '/v1/payouts/' . $created['reference']);

        self::assertResponseStatusCodeSame(Response::HTTP_OK);
        $fetched = $this->decodeResponse();
        self::assertSame($created['reference'], $fetched['reference']);
        self::assertSame('699000111', $fetched['phoneNumber']);
    }

    public function testItRejectsInvalidPayload(): void
    {
        $this->client->jsonRequest('POST', '/v1/payouts', [
            'merchantReference' => '',
            'amount' => 0,
            'currency' => 'XA',
            'phoneNumber' => 'abc',
        ]);

        self::assertResponseStatusCodeSame(Response::HTTP_UNPROCESSABLE_ENTITY);
        $payload = $this->decodeResponse();
        self::assertSame('validation_error', $payload['error']['code']);
    }

    public function testItRejectsDuplicateMerchantReference(): void
    {
        $payload = [
            'merchantReference' => 'merchant-duplicate',
            'amount' => 2500,
            'currency' => 'XAF',
            'phoneNumber' => '699000222',
        ];

        $this->client->jsonRequest('POST', '/v1/payouts', $payload);
        self::assertResponseStatusCodeSame(Response::HTTP_CREATED);

        $this->client->jsonRequest('POST', '/v1/payouts', $payload);

        self::assertResponseStatusCodeSame(Response::HTTP_CONFLICT);
    }
}
