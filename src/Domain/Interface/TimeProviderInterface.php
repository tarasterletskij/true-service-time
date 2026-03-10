<?php

declare(strict_types=1);

namespace TrueServiceTime\Domain\Interface;

use TrueServiceTime\Domain\Entity\ServerTime;
use TrueServiceTime\Domain\ValueObject\IpAddress;
use TrueServiceTime\Domain\Exception\TimeProviderException;

/**
 * Time provider interface.
 */
interface TimeProviderInterface
{
    /**
     * @throws TimeProviderException
     */
    public function getServerTime(IpAddress $ipAddress): ServerTime;

    public function getName(): string;

    public function isAvailable(): bool;
}
