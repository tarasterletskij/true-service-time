<?php

declare(strict_types=1);

namespace TrueServiceTime\Infrastructure\TimeProvider;

use DateTimeImmutable;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use TrueServiceTime\Domain\Interface\TimeProviderInterface;
use TrueServiceTime\Domain\Entity\ServerTime;
use TrueServiceTime\Domain\Exception\TimeProviderException;
use TrueServiceTime\Domain\ValueObject\IpAddress;
use TrueServiceTime\Domain\ValueObject\TimeZone;

/**
 * TimeAPI.io provider.
 * @see https://timeapi.io/
 */
final class TimeApiIoProvider implements TimeProviderInterface
{
    private const BASE_URL = 'https://timeapi.io/api';
    private const TIMEOUT = 5;

    public function __construct(
        private readonly Client $httpClient
    ) {
    }

    public function getServerTime(IpAddress $ipAddress): ServerTime
    {
        try {
            $url = self::BASE_URL . '/time/current/ip?ipAddress=' . $ipAddress->toString();
            
            $response = $this->httpClient->get($url, [
                'timeout' => self::TIMEOUT,
                'http_errors' => true,
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            if (!is_array($data) || !isset($data['dateTime'], $data['timeZone'])) {
                throw new TimeProviderException(
                    'Invalid response from TimeAPI.io: missing required fields'
                );
            }

            if (!is_string($data['dateTime']) || !is_string($data['timeZone'])) {
                throw new TimeProviderException(
                    'Invalid response from TimeAPI.io: invalid field types'
                );
            }

            $timezone = new TimeZone($data['timeZone']);
            $dateTime = new DateTimeImmutable($data['dateTime']);
            $dateTime = $dateTime->setTimezone($timezone->toDateTimeZone());

            return new ServerTime($dateTime, $timezone);
        } catch (GuzzleException $e) {
            throw new TimeProviderException(
                "Failed to fetch time from TimeAPI.io: {$e->getMessage()}",
                $e->getCode(),
                $e
            );
        } catch (\Exception $e) {
            throw new TimeProviderException(
                "Error processing TimeAPI.io response: {$e->getMessage()}",
                $e->getCode(),
                $e
            );
        }
    }

    public function getName(): string
    {
        return 'TimeAPI.io';
    }

    public function isAvailable(): bool
    {
        try {
            $response = $this->httpClient->get(self::BASE_URL . '/time/current/ip?ipAddress=8.8.8.8', [
                'timeout' => 2,
            ]);
            
            return $response->getStatusCode() === 200;
        } catch (GuzzleException) {
            return false;
        }
    }
}
