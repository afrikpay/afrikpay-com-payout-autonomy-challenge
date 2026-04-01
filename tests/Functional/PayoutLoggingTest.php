<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use Symfony\Component\HttpFoundation\Response;

final class PayoutLoggingTest extends FunctionalTestCase
{
    public function testSensitivePhoneNumbersAreMaskedInLogs(): void
    {
        $this->client->jsonRequest('POST', '/v1/payouts', [
            'merchantReference' => 'merchant-logs',
            'amount' => 900,
            'currency' => 'XAF',
            'phoneNumber' => '699000111',
        ]);

        self::assertResponseStatusCodeSame(Response::HTTP_CREATED);
        self::assertFileExists($this->challengeLogPath);

        $logs = file_get_contents($this->challengeLogPath);
        self::assertIsString($logs);
        self::assertStringNotContainsString('699000111', $logs);
    }
}
