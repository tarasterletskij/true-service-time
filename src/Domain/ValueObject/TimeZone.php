<?php

declare(strict_types=1);

namespace TrueServiceTime\Domain\ValueObject;

use DateTimeZone;
use InvalidArgumentException;

/**
 * Timezone value object.
 */
final class TimeZone
{
    private DateTimeZone $timezone;

    /**
     * @throws \InvalidArgumentException
     */
    public function __construct(string $timezone)
    {
        try {
            $this->timezone = new DateTimeZone($timezone);
        } catch (\Exception $e) {
            throw new InvalidArgumentException("Invalid timezone: {$timezone}", 0, $e);
        }
    }

    public function toDateTimeZone(): DateTimeZone
    {
        return $this->timezone;
    }

    public function getName(): string
    {
        return $this->timezone->getName();
    }

    public function __toString(): string
    {
        return $this->getName();
    }

    public function equals(TimeZone $other): bool
    {
        return $this->timezone->getName() === $other->timezone->getName();
    }
}
