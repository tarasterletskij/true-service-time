<?php

declare(strict_types=1);

namespace TrueServiceTime\Tests\Unit\Domain\ValueObject;

use InvalidArgumentException;
use PHPUnit\Framework\TestCase;
use TrueServiceTime\Domain\ValueObject\IpAddress;

class IpAddressTest extends TestCase
{
    public function testValidIpv4Address(): void
    {
        $ip = new IpAddress('192.168.1.1');
        
        $this->assertEquals('192.168.1.1', $ip->toString());
        $this->assertEquals('192.168.1.1', (string) $ip);
    }

    public function testValidIpv6Address(): void
    {
        $ip = new IpAddress('2001:0db8:85a3:0000:0000:8a2e:0370:7334');
        
        $this->assertEquals('2001:0db8:85a3:0000:0000:8a2e:0370:7334', $ip->toString());
    }

    public function testInvalidIpAddressThrowsException(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid IP address');
        
        new IpAddress('invalid-ip');
    }

    public function testEqualsReturnsTrueForSameIp(): void
    {
        $ip1 = new IpAddress('8.8.8.8');
        $ip2 = new IpAddress('8.8.8.8');
        
        $this->assertTrue($ip1->equals($ip2));
    }

    public function testEqualsReturnsFalseForDifferentIp(): void
    {
        $ip1 = new IpAddress('8.8.8.8');
        $ip2 = new IpAddress('1.1.1.1');
        
        $this->assertFalse($ip1->equals($ip2));
    }
}
