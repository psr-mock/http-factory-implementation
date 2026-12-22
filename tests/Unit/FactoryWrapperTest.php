<?php

declare(strict_types=1);

use PsrMock\Psr17\{RequestFactory, ResponseFactory, StreamFactory};

it('delegates to HttpFactory', function (): void {
    $factory = (new ReflectionProperty(StreamFactory::class, 'factory'))->getValue(new StreamFactory());

    expect($factory)->toBeInstanceOf(PsrComponents\Http\Factory\HttpFactory::class);
});

it('copies a resource from its start', function (): void {
    $resource = fopen('php://memory', 'r+b');
    fwrite($resource, 'Hello');
    $stream = (new StreamFactory())->createStreamFromResource($resource);

    expect($stream)->toBeInstanceOf(PsrMock\Psr7\Stream::class)
        ->and((string) $stream)->toBe('Hello')
        ->and(\is_resource($resource))->toBeTrue();
});

it('returns psr-mock types', function (): void {
    expect((new RequestFactory())->createRequest('GET', '/relative')->getUri())->toBeInstanceOf(PsrMock\Psr7\Uri::class)
        ->and((new ResponseFactory())->createResponse(404)->getReasonPhrase())->toBe('')
        ->and((new StreamFactory())->createStreamFromFile(__FILE__))->toBeInstanceOf(PsrMock\Psr7\Stream::class);
});

it('rejects an invalid file mode', function (): void {
    (new StreamFactory())->createStreamFromFile(__FILE__, 'q');
})->throws(RuntimeException::class, 'Could not open file: ' . __FILE__);
