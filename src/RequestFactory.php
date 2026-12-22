<?php

declare(strict_types=1);

namespace PsrMock\Psr17;

use Override;
use Psr\Http\Message\{RequestFactoryInterface, RequestInterface, UriInterface};
use PsrComponents\Http\Factory\HttpFactory;
use PsrMock\Psr7\{Request, Uri};

use function is_string;
use function strpos;
use function substr;

final readonly class RequestFactory implements RequestFactoryInterface
{
    private HttpFactory $factory;

    public function __construct()
    {
        $this->factory = new HttpFactory();
    }

    /**
     * @psalm-suppress MixedArgument
     */
    #[Override]
    public function createRequest(string $method, mixed $uri): RequestInterface
    {
        return new Request($method, $this->parseUri($uri));
    }

    private function parseUri(UriInterface | string $uri): UriInterface
    {
        if (! is_string($uri)) {
            return $uri;
        }

        $parsed = $this->factory->createUri($uri);
        $userInfo = $parsed->getUserInfo();
        $separator = strpos($userInfo, ':');

        return new Uri(
            scheme: $parsed->getScheme(),
            host: $parsed->getHost(),
            port: $parsed->getPort(),
            user: false === $separator ? $userInfo : substr($userInfo, 0, $separator),
            pass: false === $separator ? '' : substr($userInfo, $separator + 1),
            path: $parsed->getPath(),
            query: $parsed->getQuery(),
            fragment: $parsed->getFragment(),
        );
    }
}
