<?php

declare(strict_types=1);

namespace TrueServiceTime\Tests\Integration;

use DateTimeImmutable;
use GuzzleHttp\Client;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use PHPUnit\Framework\TestCase;
use Psr\Clock\ClockInterface;
use TrueServiceTime\Application\Factory\TimeServiceFactory;

class TimeServiceIntegrationTest extends TestCase
{
    public function testGetServerTimeWithMockedTimeApi(): void
    {
        $mock = new MockHandler([
            new Response(200, [], (string) json_encode([
                'dateTime' => '2024-03-09T21:11:00+02:00',
                'timeZone' => 'Europe/Kiev',
            ])),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $service = TimeServiceFactory::create($client);
        $clock = $service->getServerTime('8.8.8.8');

        $this->assertInstanceOf(ClockInterface::class, $clock);
        $now = $clock->now();
        $this->assertInstanceOf(DateTimeImmutable::class, $now);
        $this->assertEquals('Europe/Kiev', $now->getTimezone()->getName());
        $this->assertEquals('2024-03-09 21:11:00', $now->format('Y-m-d H:i:s'));
    }

    public function testAutoIpDetection(): void
    {
        $mock = new MockHandler([
            new Response(200, [], (string) json_encode([
                'ip' => '8.8.8.8',
            ])),
            new Response(200, [], (string) json_encode([
                'dateTime' => '2024-03-09T21:11:00+00:00',
                'timeZone' => 'UTC',
            ])),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $service = TimeServiceFactory::create($client);
        $clock = $service->getServerTime();

        $this->assertInstanceOf(ClockInterface::class, $clock);
        $now = $clock->now();
        $this->assertEquals('UTC', $now->getTimezone()->getName());
    }

    public function testFallbackToSystemTime(): void
    {
        $mock = new MockHandler([
            new Response(500),
        ]);

        $handlerStack = HandlerStack::create($mock);
        $client = new Client(['handler' => $handlerStack]);

        $service = TimeServiceFactory::create($client);
        $clock = $service->getServerTime('8.8.8.8');

        $this->assertInstanceOf(ClockInterface::class, $clock);
        $this->assertInstanceOf(DateTimeImmutable::class, $clock->now());
    }
}
