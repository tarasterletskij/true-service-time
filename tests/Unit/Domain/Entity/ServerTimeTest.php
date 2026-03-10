<?php

declare(strict_types=1);

namespace TrueServiceTime\Tests\Unit\Domain\Entity;

use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use TrueServiceTime\Domain\Entity\ServerTime;
use TrueServiceTime\Domain\ValueObject\TimeZone;

class ServerTimeTest extends TestCase
{
    public function testToTimeZone(): void
    {
        $dateTime = new DateTimeImmutable('2024-03-09 21:00:00', new \DateTimeZone('UTC'));
        $timezone = new TimeZone('UTC');
        
        $serverTime = new ServerTime($dateTime, $timezone);
        
        $newTimezone = new TimeZone('America/New_York');
        $converted = $serverTime->toTimeZone($newTimezone);
        
        $this->assertEquals('America/New_York', $converted->getTimeZone()->getName());
        $this->assertNotEquals($serverTime->getDateTime()->format('H:i'), $converted->getDateTime()->format('H:i'));
    }
}
