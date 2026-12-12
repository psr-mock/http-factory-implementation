<?php

declare(strict_types=1);

use Psr\Http\Message\{ResponseFactoryInterface, ResponseInterface};
use PsrMock\Psr17\ResponseFactory;

beforeEach(function (): void {
    $this->factory = new ResponseFactory();
});

it('should implement the ResponseFactoryInterface', function (): void {
    expect($this->factory)
        ->toBeInstanceOf(ResponseFactoryInterface::class);
});

it('should create a new response with a status code', function (): void {
    $response = $this->factory->createResponse(418);

    expect($response)
        ->toBeInstanceOf(ResponseInterface::class);

    expect($response->getStatusCode())
        ->toBe(418);
});

it('should create a new response with headers', function (): void {
    $headers = ['Content-Type' => 'application/json'];
    $response = $this->factory->createResponse(200)->withHeader('Content-Type', 'application/json');

    expect($response)
        ->toBeInstanceOf(ResponseInterface::class);

    expect($response->getStatusCode())
        ->toBe(200);

    expect($response->getHeader('Content-Type'))
        ->toBe(['application/json']);
});

it('should create a new response with a body', function (): void {
    $body = 'Hello, world!';
    $response = $this->factory->createResponse(200);
    $response->getBody()->write($body);

    expect($response)
        ->toBeInstanceOf(ResponseInterface::class);

    expect($response->getStatusCode())
        ->toBe(200);

    expect((string) $response->getBody())
        ->toBe($body);
});
