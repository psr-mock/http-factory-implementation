<?php

declare(strict_types=1);

namespace PsrMock\Psr17;

use Override;
use Psr\Http\Message\{StreamFactoryInterface, StreamInterface};
use PsrComponents\Http\Factory\HttpFactory;
use PsrMock\Psr7\Stream;
use RuntimeException;
use Throwable;

use function is_string;
use function sprintf;
use function stream_get_contents;

final readonly class StreamFactory implements StreamFactoryInterface
{
    private HttpFactory $factory;

    public function __construct()
    {
        $this->factory = new HttpFactory();
    }

    #[Override]
    public function createStream(string $content = ''): StreamInterface
    {
        return new Stream($content);
    }

    #[Override]
    public function createStreamFromFile(string $filename, string $mode = 'r'): StreamInterface
    {
        try {
            $stream = $this->factory->createStreamFromFile($filename, $mode);
        } catch (Throwable $throwable) {
            throw new RuntimeException(sprintf('Could not open file: %s', $filename), 0, $throwable);
        }

        return new Stream($stream->detach());
    }

    #[Override]
    public function createStreamFromResource(mixed $resource): StreamInterface
    {
        try {
            $this->factory->createStreamFromResource($resource);
            $contents = stream_get_contents($resource, null, 0);
        } catch (Throwable $throwable) {
            throw new RuntimeException('Could not read from resource', 0, $throwable);
        }

        if (! is_string($contents)) {
            throw new RuntimeException('Could not read from resource');
        }

        return new Stream($contents);
    }
}
