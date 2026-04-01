<?php

declare(strict_types=1);

namespace App\Tests\Functional;

use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Filesystem\Filesystem;

abstract class FunctionalTestCase extends WebTestCase
{
    protected KernelBrowser $client;
    protected string $storagePath;
    protected string $challengeLogPath;

    protected function setUp(): void
    {
        parent::setUp();

        self::ensureKernelShutdown();
        $this->client = static::createClient();

        $container = static::getContainer();
        $this->storagePath = $container->getParameter('app.payout_storage_path');
        $this->challengeLogPath = $container->getParameter('app.challenge_log_path');

        $filesystem = new Filesystem();
        $filesystem->mkdir(dirname($this->storagePath));
        $filesystem->remove([$this->storagePath, $this->challengeLogPath]);
    }

    protected function decodeResponse(): array
    {
        $content = (string) $this->client->getResponse()->getContent();

        return json_decode($content, true, 512, JSON_THROW_ON_ERROR);
    }
}
