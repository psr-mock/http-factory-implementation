<?php

declare(strict_types=1);

use Psr\Http\Message\{RequestFactoryInterface, RequestInterface, UriInterface};
use PsrMock\Psr17\RequestFactory;

beforeEach(function (): void {
    $this->factory = new RequestFactory();
});

it('should implement the RequestFactoryInterface', function (): void {
    expect($this->factory)
        ->toBeInstanceOf(RequestFactoryInterface::class);
});

it('should create a new request using a UriInterface', function (): void {
    $uri = $this->createMock(UriInterface::class);
    $request = $this->factory->createRequest('GET', $uri);

    expect($request)
        ->toBeInstanceOf(RequestInterface::class);

    expect($request->getMethod())
        ->toBe('GET');

    expect($request->getUri())
        ->toBe($uri);
});

it('should create a new request with a string', function (): void {
    $uri = 'https://example.com';
    $request = $this->factory->createRequest('GET', $uri);

    expect($request)
        ->toBeInstanceOf(RequestInterface::class);

    expect($request->getMethod())
        ->toBe('GET');

    expect((string) $request->getUri())
        ->toBe($uri);
});

it('should create a new request with headers', function (): void {
    $uri = $this->createMock(UriInterface::class);

    $request = $this->factory->createRequest('POST', $uri)
        ->withHeader('Content-Type', 'application/json');

    expect($request->getMethod())
        ->toBe('POST');

    expect($request->getUri())
        ->toBe($uri);

    expect($request->getHeaderLine('Content-Type'))
        ->toBe('application/json');
});

it('should return an instance of UriInterface', function (): void {
    $uri = $this->factory->createRequest('GET', 'https://www.example.com');
    expect($uri->getUri())->toBeInstanceOf(UriInterface::class);
});

it('should parse the scheme', function (): void {
    $uri = $this->factory->createRequest('GET', 'https://www.example.com');
    expect($uri->getUri()->getScheme())->toBe('https');
});

it('should parse the authentication', function (): void {
    $uri = $this->factory->createRequest('GET', 'https://user:pass@example.com');
    expect($uri->getUri()->getUserInfo())->toBe('user:pass');
});

it('should parse the host', function (): void {
    $uri = $this->factory->createRequest('GET', 'https://www.example.com');
    expect($uri->getUri()->getHost())->toBe('www.example.com');
});

it('should parse the port', function (): void {
    $uri = $this->factory->createRequest('GET', 'https://www.example.com:8080');
    expect($uri->getUri()->getPort())->toBe(8080);
});

it('should parse the path', function (): void {
    $uri = $this->factory->createRequest('GET', 'https://www.example.com/path/to/resource');
    expect($uri->getUri()->getPath())->toBe('/path/to/resource');
});

it('should parse the query', function (): void {
    $uri = $this->factory->createRequest('GET', 'https://www.example.com?foo=bar&baz=qux');
    expect($uri->getUri()->getQuery())->toBe('foo=bar&baz=qux');
});

it('should parse the fragment', function (): void {
    $uri = $this->factory->createRequest('GET', 'https://www.example.com#top');
    expect($uri->getUri()->getFragment())->toBe('top');
});
