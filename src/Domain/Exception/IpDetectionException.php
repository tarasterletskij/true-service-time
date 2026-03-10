<?php

declare(strict_types=1);

namespace TrueServiceTime\Domain\Exception;

use RuntimeException;

/**
 * Exception thrown when IP detection fails.
 */
class IpDetectionException extends RuntimeException
{
}
