<?php

declare(strict_types=1);

namespace TrueServiceTime\Domain\Entity;

use DateTimeImmutable;
use TrueServiceTime\Domain\ValueObject\TimeZone;

/**
 * Server time with timezone information.
 */
final class ServerTime
{
    public function __construct(
        private readonly DateTimeImmutable $dateTime,
        private readonly TimeZone $timezone
    ) {
    }

    public function getDateTime(): DateTimeImmutable
    {
        return $this->dateTime;
    }

    public function getTimeZone(): TimeZone
    {
        return $this->timezone;
    }

    public function toTimeZone(TimeZone $targetTimezone): ServerTime
    {
        $newDateTime = $this->dateTime->setTimezone($targetTimezone->toDateTimeZone());
        return new ServerTime($newDateTime, $targetTimezone);
    }
}
