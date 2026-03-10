<?php

declare(strict_types=1);

namespace TrueServiceTime\Tests\Unit\Domain\ValueObject;

use DateTimeZone;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use TrueServiceTime\Domain\ValueObject\TimeZone;

class TimeZoneTest extends TestCase
{
    public function testValidTimezone(): void
    {
        $timezone = new TimeZone('Europe/Kiev');
        
        $this->assertEquals('Europe/Kiev', $timezone->getName());
        $this->assertInstanceOf(DateTimeZone::class, $timezone->toDateTimeZone());
    }

    public function testInvalidTimezoneThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid timezone');
        
        new TimeZone('Invalid/Timezone');
    }

    public function testToString(): void
    {
        $timezone = new TimeZone('America/New_York');
        
        $this->assertEquals('America/New_York', (string) $timezone);
    }

    public function testEqualsReturnsTrueForSameTimezone(): void
    {
        $tz1 = new TimeZone('UTC');
        $tz2 = new TimeZone('UTC');
        
        $this->assertTrue($tz1->equals($tz2));
    }

    public function testEqualsReturnsFalseForDifferentTimezone(): void
    {
        $tz1 = new TimeZone('UTC');
        $tz2 = new TimeZone('Europe/London');
        
        $this->assertFalse($tz1->equals($tz2));
    }
}
