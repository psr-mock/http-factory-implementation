# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/), and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

## [Unreleased]

## [1.2.0] - 2026-12-22

### Changed

-   The minimum PHP version is 8.5, the oldest supported `psr/http-message` release is 2.0, and `psr-mock/http-message-implementation` 1.2 is required. Composer keeps projects on older PHP versions on 1.1.
-   The factories now delegate to [psr-components/http-factory](https://github.com/psr-components/http-factory) for URI parsing and for opening files and resources, and still return `PsrMock\Psr7` objects. Their methods and exception messages are unchanged.
-   `createStreamFromFile()` throws `RuntimeException` for a directory or an invalid mode such as `rw`, which 1.1 opened. New code should use psr-components directly; this package remains as a transition layer.

## [1.1.0] - 2026-12-12

### Added

-   Support for `psr/http-message` 2.

### Changed

-   The minimum PHP version is 8.2.
-   Requires `psr-mock/http-message-implementation` 1.1, and with it `psr/http-message` 1.1 or newer.

## [1.0.0] - 2023-27-03

### Added

-   First release.
