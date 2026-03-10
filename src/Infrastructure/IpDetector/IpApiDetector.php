<?php

declare(strict_types=1);

namespace TrueServiceTime\Infrastructure\IpDetector;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use TrueServiceTime\Domain\Interface\IpDetectorInterface;
use TrueServiceTime\Domain\Exception\IpDetectionException;
use TrueServiceTime\Domain\ValueObject\IpAddress;

/**
 * ipify.org IP detector.
 * @see https://www.ipify.org/
 */
final class IpApiDetector implements IpDetectorInterface
{
    private const API_URL = 'https://api.ipify.org';
    private const TIMEOUT = 3;

    public function __construct(
        private readonly Client $httpClient
    ) {
    }

    public function detectExternalIp(): IpAddress
    {
        try {
            $response = $this->httpClient->get(self::API_URL, [
                'query' => ['format' => 'json'],
                'timeout' => self::TIMEOUT,
                'http_errors' => true,
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            if (!is_array($data) || !isset($data['ip'])) {
                throw new IpDetectionException('Invalid response from IP detection service');
            }

            if (!is_string($data['ip'])) {
                throw new IpDetectionException('Invalid IP format in response');
            }

            return new IpAddress($data['ip']);
        } catch (GuzzleException $e) {
            throw new IpDetectionException(
                "Failed to detect external IP: {$e->getMessage()}",
                $e->getCode(),
                $e
            );
        } catch (\InvalidArgumentException $e) {
            throw new IpDetectionException(
                "Invalid IP address received: {$e->getMessage()}",
                $e->getCode(),
                $e
            );
        }
    }
}
