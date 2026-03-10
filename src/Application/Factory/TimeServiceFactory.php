<?php

declare(strict_types=1);

namespace TrueServiceTime\Application\Factory;

use GuzzleHttp\Client;
use Psr\Log\LoggerInterface;
use TrueServiceTime\Application\Service\TimeService;
use TrueServiceTime\Domain\Interface\IpDetectorInterface;
use TrueServiceTime\Infrastructure\IpDetector\IpApiDetector;
use TrueServiceTime\Infrastructure\TimeProvider\TimeApiIoProvider;
use TrueServiceTime\Domain\Interface\TimeProviderInterface;

/**
 * Factory for creating TimeService instances.
 */
final class TimeServiceFactory
{
    /**
     * @param array<string, mixed> $config
     */
    public static function createHttpClient(array $config = []): Client
    {
        $defaultConfig = [
            'timeout' => 5.0,
            'verify' => true,
            'headers' => [
                'User-Agent' => 'TrueServiceTime/1.0',
                'Accept' => 'application/json',
            ],
        ];

        return new Client(array_merge($defaultConfig, $config));
    }

    /**
     * Create TimeService with default provider.
     */
    public static function create(?Client $httpClient = null, ?LoggerInterface $logger = null): TimeService
    {
        $client = $httpClient ?? self::createHttpClient();

        $timeProvider = new TimeApiIoProvider($client);
        $ipDetector = new IpApiDetector($client);

        return new TimeService($timeProvider, $ipDetector, $logger);
    }

    /**
     * Create TimeService with custom provider.
     */
    public static function createWithProvider(
        TimeProviderInterface $timeProvider,
        ?IpDetectorInterface $ipDetector = null,
        ?Client $httpClient = null,
        ?LoggerInterface $logger = null
    ): TimeService {
        $client = $httpClient ?? self::createHttpClient();
        $detector = $ipDetector ?? new IpApiDetector($client);

        return new TimeService($timeProvider, $detector, $logger);
    }
}
