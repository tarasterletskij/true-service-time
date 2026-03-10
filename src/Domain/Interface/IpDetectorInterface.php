<?php

declare(strict_types=1);

namespace TrueServiceTime\Domain\Interface;

use TrueServiceTime\Domain\ValueObject\IpAddress;
use TrueServiceTime\Domain\Exception\IpDetectionException;

/**
 * IP detector interface.
 */
interface IpDetectorInterface
{
    /**
     * @throws IpDetectionException
     */
    public function detectExternalIp(): IpAddress;
}
