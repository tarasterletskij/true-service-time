<?php

declare(strict_types=1);

namespace TrueServiceTime\Application\Service;

use Psr\Clock\ClockInterface;
use TrueServiceTime\Application\Clock\ServerTimeClock;
use TrueServiceTime\Domain\Interface\IpDetectorInterface;
use TrueServiceTime\Domain\Interface\TimeProviderInterface;
use TrueServiceTime\Domain\Exception\IpDetectionException;
use TrueServiceTime\Domain\Exception\TimeProviderException;
use TrueServiceTime\Domain\ValueObject\IpAddress;

/**
 * Retrieves server time based on IP geolocation.
 */
final class TimeService
{
    private const MAX_RETRY_ATTEMPTS = 3;

    public function __construct(
        private readonly TimeProviderInterface $timeProvider,
        private readonly IpDetectorInterface $ipDetector
    ) {
    }

    /**
     * Get server time. Auto-detects IP if not provided.
     * Retries up to MAX_RETRY_ATTEMPTS times on failure.
     * 
     * @throws IpDetectionException If IP detection fails
     * @throws TimeProviderException If time provider fails after all retries
     * @throws \InvalidArgumentException If provided IP address is invalid
     */
    public function getServerTime(?string $ip = null): ClockInterface
    {
        $ipAddress = $ip !== null 
            ? new IpAddress($ip) 
            : $this->ipDetector->detectExternalIp();

        $lastException = null;
        
        for ($attempt = 1; $attempt <= self::MAX_RETRY_ATTEMPTS; $attempt++) {
            try {
                $serverTime = $this->timeProvider->getServerTime($ipAddress);
                return new ServerTimeClock($serverTime);
            } catch (TimeProviderException $e) {
                $lastException = $e;
                if ($attempt < self::MAX_RETRY_ATTEMPTS) {
                    continue;
                }
            }
        }

        throw $lastException;
    }
}
