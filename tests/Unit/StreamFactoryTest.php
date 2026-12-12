<?php

declare(strict_types=1);

use Psr\Http\Message\{StreamFactoryInterface, StreamInterface};
use PsrMock\Psr17\StreamFactory;

beforeEach(function (): void {
    $this->streamFactory = new StreamFactory();
});

it('should implement the StreamFactoryInterface', function (): void {
    expect($this->streamFactory)->toBeInstanceOf(StreamFactoryInterface::class);
});

it('should create a new stream from a string', function (): void {
    $string = 'Hello, world!';
    $stream = $this->streamFactory->createStream($string);

    expect($stream)
        ->toBeInstanceOf(StreamInterface::class);

    expect($stream->getContents())
        ->toBe($string);
});

it('should create a new stream from a file', function (): void {
    $file = __DIR__ . '/StreamFactoryTest.tmp';
    $stream = $this->streamFactory->createStreamFromFile($file, 'w');

    expect($stream)
        ->toBeInstanceOf(StreamInterface::class);

    expect($stream->getMetadata('uri'))
        ->toBe($file);
});

it('should create a new stream from a resource', function (): void {
    $resource = fopen('php://memory', 'r+b');
    fwrite($resource, 'Hello, world!');

    $stream = $this->streamFactory->createStreamFromResource($resource);

    expect($stream)
        ->toBeInstanceOf(StreamInterface::class);

    expect((string) $stream)
        ->toBe('Hello, world!');

    fclose($resource);
});

it('throws an exception when the file cannot be opened', function (): void {
    $this->streamFactory->createStreamFromFile('invalid-file');
})->throws(RuntimeException::class, 'Could not open file: invalid-file');

it('throws an exception when the resource cannot be read', function (): void {
    $resource = fopen('php://memory', 'rb');
    fclose($resource);

    $this->streamFactory->createStreamFromResource($resource);
})->throws(RuntimeException::class, 'Could not read from resource');

it('throws an exception when the resource is not a stream', function (): void {
    $this->streamFactory->createStreamFromResource(stream_context_create());
})->throws(RuntimeException::class, 'Could not read from resource');
