<?php

declare(strict_types=1);

namespace TrueServiceTime\Domain\Exception;

use RuntimeException;

/**
 * Exception thrown when a time provider fails to fetch time.
 */
class TimeProviderException extends RuntimeException
{
}
