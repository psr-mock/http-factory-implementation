**Lightweight mocking library for [PSR-17 HTTP Factory](https://www.php-fig.org/psr/psr-17/) and [PSR-7 HTTP Message](https://www.php-fig.org/psr/psr-7) implementations, tailor-made to help you create test suites that are easier to write and maintain.**

[![packagist](https://img.shields.io/packagist/dt/psr-mock/http-factory-implementation)](https://packagist.org/packages/psr-mock/http-factory-implementation) [![status](https://img.shields.io/github/checks-status/psr-mock/http-factory-implementation/1.x)]() [![coverage](https://raw.githubusercontent.com/psr-mock/http-factory-implementation/coverlint/coverage.svg)]() [![license](https://img.shields.io/github/license/psr-mock/http-factory-implementation)]()

This library is primarily intended for use in libraries like SDKs that consume PSR implementations without requiring hard dependencies on specific libraries. The library mocks a real-world implementation and strictly adheres to PSR specifications, enabling you to create test suites that are easier to write and maintain. The library also exposes a robust developer API to help you debug and fix test failures substantially faster.

This package is part of the [PSR Mock](https://github.com/psr-mock) suite of mocking libraries.

> [!NOTE]
> PSR Mock is now a thin layer over [psr-components](https://github.com/psr-components/psr-components), which replaces it. This package keeps working for existing test suites; for new code, use [psr-components/http-factory](https://github.com/psr-components/http-factory) directly.

## Requirements

-   PHP 8.5+
-   Composer 2.0+

## Installation

```bash
composer require --dev psr-mock/http-factory-implementation
```

Only install this library as a development dependency (`--dev`).
It's not built for use in production environments.

---

This library is not produced or endorsed by, or otherwise affiliated with, the PHP-FIG.
