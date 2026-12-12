<?php

declare(strict_types=1);

namespace PsrMock\Psr17;

use Override;
use Psr\Http\Message\{StreamFactoryInterface, StreamInterface};
use PsrMock\Psr7\Stream;
use RuntimeException;

use Throwable;

use function is_resource;
use function sprintf;

final class StreamFactory implements StreamFactoryInterface
{
    #[Override]
    public function createStream(string $content = ''): StreamInterface
    {
        return new Stream($content);
    }

    #[Override]
    public function createStreamFromFile(string $filename, string $mode = 'r'): StreamInterface
    {
        $stream = @fopen($filename, $mode);

        if (false === $stream) {
            throw new RuntimeException(sprintf('Could not open file: %s', $filename));
        }

        return new Stream($stream);
    }

    #[Override]
    public function createStreamFromResource(mixed $resource): StreamInterface
    {
        $stream = false;

        try {
            $stream = is_resource($resource) ? stream_get_contents($resource, null, 0) : false;
        } catch (Throwable) {
        }

        if (false === $stream) {
            throw new RuntimeException('Could not read from resource');
        }

        return new Stream($stream);
    }
}
