# Changelog

All notable changes to `true-service-time-test` will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [2.2.0] - 2024-03-10

### Added
- Configurable HTTP client via TimeServiceFactory::createHttpClient()
- Exception-based error handling with proper PHPDoc annotations
- Test for timezone correctness (testTimeIsNotConvertedWhenTimezoneMatches)

### Changed
- **BREAKING**: TimeService now throws exceptions instead of falling back to system time
- **BREAKING**: Removed PSR-3 Logger support (no longer needed without fallback)
- Removed WorldTimeAPI provider (kept only TimeAPI.io)
- Simplified TimeService to use single provider instead of array
- TimeServiceFactory::createWithProviders() renamed to createWithProvider()
- Use API's `date` and `time` fields instead of parsing `dateTime` with regex
- Fixed timezone handling to prevent double offset application
- Improved test quality by removing getter-only tests
- Enhanced unit tests with actual data assertions

### Removed
- WorldTimeApiProvider class
- Fallback to system time (now throws exceptions)
- PSR-3 Logger dependency and support
- Unused methods: isAvailable(), getName() from TimeProviderInterface
- Unnecessary getter tests (testGetDateTime, testGetTimeZone, testGetServerTime)

## [1.0.0] - 2024-03-10

### Added
- PSR-20 Clock interface implementation
- TimeService with automatic IP detection and time retrieval
- TimeAPI.io provider for fetching server time by IP
- IP detection via IpApiDetector using ipify.org
- Domain entities and value objects:
  - ServerTime entity
  - IpAddress value object with validation
  - TimeZone value object
- Factory pattern for service instantiation
- Fallback to system time on API failure
- Error handling with custom exceptions:
  - TimeProviderException
  - IpDetectionException
- Timeout protection (5s for time APIs, 3s for IP detection)
- Full PHPUnit test suite with 100% coverage
- PHPStan static analysis (level max)
- Comprehensive PhpDoc documentation
- GitHub Actions CI/CD workflow
- MIT License

### Technical Details
- PHP 8.3+ support
- Guzzle HTTP client ^7.8
- PSR-20 Clock interface ^1.0
- Strict types enabled
- PSR-12 coding standards

[2.2.0]: https://github.com/tarasterletskij/true-service-time/releases/tag/v2.2.0
[1.0.0]: https://github.com/tarasterletskij/true-service-time/releases/tag/v1.0.0
