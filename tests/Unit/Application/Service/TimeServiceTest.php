<?php

declare(strict_types=1);

namespace TrueServiceTime\Tests\Unit\Application\Service;

use DateTimeImmutable;
use PHPUnit\Framework\TestCase;
use Psr\Clock\ClockInterface;
use TrueServiceTime\Application\Service\TimeService;
use TrueServiceTime\Domain\Interface\IpDetectorInterface;
use TrueServiceTime\Domain\Interface\TimeProviderInterface;
use TrueServiceTime\Domain\Entity\ServerTime;
use TrueServiceTime\Domain\Exception\IpDetectionException;
use TrueServiceTime\Domain\Exception\TimeProviderException;
use TrueServiceTime\Domain\ValueObject\IpAddress;
use TrueServiceTime\Domain\ValueObject\TimeZone;

class TimeServiceTest extends TestCase
{
    public function testGetServerTimeWithProvidedIp(): void
    {
        $ipAddress = new IpAddress('8.8.8.8');
        $expectedDateTime = new DateTimeImmutable('2024-03-09 21:00:00');
        $serverTime = new ServerTime($expectedDateTime, new TimeZone('UTC'));

        $provider = $this->createMock(TimeProviderInterface::class);
        $provider->expects($this->once())
            ->method('getServerTime')
            ->with($this->callback(fn($ip) => $ip->toString() === '8.8.8.8'))
            ->willReturn($serverTime);

        $ipDetector = $this->createMock(IpDetectorInterface::class);
        $ipDetector->expects($this->never())->method('detectExternalIp');

        $service = new TimeService($provider, $ipDetector);
        $clock = $service->getServerTime('8.8.8.8');

        $this->assertInstanceOf(ClockInterface::class, $clock);
        $this->assertEquals($expectedDateTime, $clock->now());
        $this->assertEquals('UTC', $clock->now()->getTimezone()->getName());
    }

    public function testGetServerTimeWithAutoDetectedIp(): void
    {
        $ipAddress = new IpAddress('1.2.3.4');
        $expectedDateTime = new DateTimeImmutable('2024-03-09 21:00:00', new \DateTimeZone('Europe/Kiev'));
        $expectedTimezone = new TimeZone('Europe/Kiev');
        $serverTime = new ServerTime($expectedDateTime, $expectedTimezone);

        $provider = $this->createMock(TimeProviderInterface::class);
        $provider->expects($this->once())
            ->method('getServerTime')
            ->with($this->callback(fn($ip) => $ip->toString() === '1.2.3.4'))
            ->willReturn($serverTime);

        $ipDetector = $this->createMock(IpDetectorInterface::class);
        $ipDetector->expects($this->once())
            ->method('detectExternalIp')
            ->willReturn($ipAddress);

        $service = new TimeService($provider, $ipDetector);
        $clock = $service->getServerTime();

        $this->assertInstanceOf(ClockInterface::class, $clock);
        $this->assertEquals($expectedDateTime, $clock->now());
        $this->assertEquals('Europe/Kiev', $clock->now()->getTimezone()->getName());
    }


    public function testThrowsExceptionWhenProviderFails(): void
    {
        $provider = $this->createMock(TimeProviderInterface::class);
        $provider->method('getServerTime')
            ->willThrowException(new TimeProviderException('Failed'));

        $ipDetector = $this->createMock(IpDetectorInterface::class);
        $ipDetector->method('detectExternalIp')
            ->willReturn(new IpAddress('8.8.8.8'));

        $service = new TimeService($provider, $ipDetector);

        $this->expectException(TimeProviderException::class);
        $this->expectExceptionMessage('Failed');
        $service->getServerTime();
    }

    public function testRetriesThreeTimesBeforeThrowingException(): void
    {
        $provider = $this->createMock(TimeProviderInterface::class);
        $provider->expects($this->exactly(3))
            ->method('getServerTime')
            ->willThrowException(new TimeProviderException('Failed'));

        $ipDetector = $this->createMock(IpDetectorInterface::class);
        $ipDetector->method('detectExternalIp')
            ->willReturn(new IpAddress('8.8.8.8'));

        $service = new TimeService($provider, $ipDetector);

        $this->expectException(TimeProviderException::class);
        $service->getServerTime();
    }

    public function testSucceedsOnSecondRetry(): void
    {
        $expectedDateTime = new DateTimeImmutable('2024-03-09 21:00:00');
        $serverTime = new ServerTime($expectedDateTime, new TimeZone('UTC'));

        $provider = $this->createMock(TimeProviderInterface::class);
        $provider->expects($this->exactly(2))
            ->method('getServerTime')
            ->willReturnOnConsecutiveCalls(
                $this->throwException(new TimeProviderException('Failed')),
                $serverTime
            );

        $ipDetector = $this->createMock(IpDetectorInterface::class);
        $ipDetector->method('detectExternalIp')
            ->willReturn(new IpAddress('8.8.8.8'));

        $service = new TimeService($provider, $ipDetector);
        $clock = $service->getServerTime();

        $this->assertInstanceOf(ClockInterface::class, $clock);
        $this->assertEquals($expectedDateTime, $clock->now());
    }

    public function testThrowsExceptionWhenIpDetectionFails(): void
    {
        $provider = $this->createMock(TimeProviderInterface::class);
        $provider->expects($this->never())->method('getServerTime');

        $ipDetector = $this->createMock(IpDetectorInterface::class);
        $ipDetector->method('detectExternalIp')
            ->willThrowException(new IpDetectionException('Failed'));

        $service = new TimeService($provider, $ipDetector);

        $this->expectException(IpDetectionException::class);
        $this->expectExceptionMessage('Failed');
        $service->getServerTime();
    }

}
