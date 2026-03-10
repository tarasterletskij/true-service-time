<?php

declare(strict_types=1);

namespace TrueServiceTime\Application\Service;

use Psr\Clock\ClockInterface;
use Psr\Log\LoggerInterface;
use Psr\Log\NullLogger;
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
    private readonly LoggerInterface $logger;

    public function __construct(
        private readonly TimeProviderInterface $timeProvider,
        private readonly IpDetectorInterface $ipDetector,
        ?LoggerInterface $logger = null
    ) {
        $this->logger = $logger ?? new NullLogger();
    }

    /**
     * Get server time. Auto-detects IP if not provided.
     * Falls back to system time on error.
     */
    public function getServerTime(?string $ip = null): ClockInterface
    {
        try {
            $ipAddress = $ip !== null 
                ? new IpAddress($ip) 
                : $this->ipDetector->detectExternalIp();

            return $this->fetchTimeWithFallback($ipAddress);
        } catch (IpDetectionException $e) {
            $this->logger->warning('IP detection failed: {message}', ['message' => $e->getMessage()]);
            return $this->createFallbackClock();
        } catch (\InvalidArgumentException $e) {
            $this->logger->warning('Invalid IP address provided: {message}', ['message' => $e->getMessage()]);
            return $this->createFallbackClock();
        }
    }

    private function fetchTimeWithFallback(IpAddress $ipAddress): ClockInterface
    {
        try {
            $serverTime = $this->timeProvider->getServerTime($ipAddress);
            return new ServerTimeClock($serverTime);
        } catch (TimeProviderException $e) {
            $this->logger->warning('Time provider failed: {message}', ['message' => $e->getMessage()]);
            return $this->createFallbackClock();
        }
    }

    private function createFallbackClock(): ClockInterface
    {
        return new ServerTimeClock(
            new \TrueServiceTime\Domain\Entity\ServerTime(
                new \DateTimeImmutable(),
                new \TrueServiceTime\Domain\ValueObject\TimeZone(date_default_timezone_get())
            )
        );
    }
}
