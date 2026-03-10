<?php

declare(strict_types=1);

namespace TrueServiceTime\Domain\ValueObject;

use InvalidArgumentException;

/**
 * IP address value object (IPv4 or IPv6).
 */
final class IpAddress
{
    private string $value;

    /**
     * @throws \InvalidArgumentException
     */
    public function __construct(string $value)
    {
        if (!filter_var($value, FILTER_VALIDATE_IP)) {
            throw new InvalidArgumentException("Invalid IP address: {$value}");
        }

        $this->value = $value;
    }

    public function toString(): string
    {
        return $this->value;
    }

    public function __toString(): string
    {
        return $this->value;
    }

    public function equals(IpAddress $other): bool
    {
        return $this->value === $other->value;
    }
}
