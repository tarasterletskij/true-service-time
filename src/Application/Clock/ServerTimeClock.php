<?php

declare(strict_types=1);

namespace TrueServiceTime\Application\Clock;

use DateTimeImmutable;
use Psr\Clock\ClockInterface;
use TrueServiceTime\Domain\Entity\ServerTime;

/**
 * Clock implementation wrapping ServerTime entity.
 */
final class ServerTimeClock implements ClockInterface
{
    public function __construct(
        private readonly ServerTime $serverTime
    ) {
    }

    public function now(): DateTimeImmutable
    {
        return $this->serverTime->getDateTime();
    }

    public function getServerTime(): ServerTime
    {
        return $this->serverTime;
    }
}
