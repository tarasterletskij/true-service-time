<?php

declare(strict_types=1);

namespace TrueServiceTime\Tests\Unit\Application\Clock;

use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use Psr\Clock\ClockInterface;
use TrueServiceTime\Application\Clock\ServerTimeClock;
use TrueServiceTime\Domain\Entity\ServerTime;
use TrueServiceTime\Domain\ValueObject\TimeZone;

class ServerTimeClockTest extends TestCase
{
    public function testImplementsClockInterface(): void
    {
        $dateTime = new DateTimeImmutable('2024-03-09 21:00:00');
        $timezone = new TimeZone('UTC');
        $serverTime = new ServerTime($dateTime, $timezone);
        
        $clock = new ServerTimeClock($serverTime);
        
        $this->assertInstanceOf(ClockInterface::class, $clock);
    }

    public function testNowReturnsDateTimeImmutable(): void
    {
        $dateTime = new DateTimeImmutable('2024-03-09 21:00:00');
        $timezone = new TimeZone('UTC');
        $serverTime = new ServerTime($dateTime, $timezone);
        
        $clock = new ServerTimeClock($serverTime);
        
        $this->assertInstanceOf(DateTimeImmutable::class, $clock->now());
    }
}
