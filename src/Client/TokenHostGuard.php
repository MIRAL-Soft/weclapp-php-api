<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Client;

use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use Psr\Http\Message\RequestInterface;

/**
 * Keeps the weclapp API token on the tenant host, and on an encrypted connection.
 *
 * The token travels in a custom "AuthenticationToken" header, which HttpClient installs as a
 * Guzzle default header, so it is attached to every request the client makes. Guzzle follows
 * redirects on its own and removes the standard "Authorization" and "Cookie" headers when a
 * redirect changes host, but it has no reason to know about a vendor's custom header. Without
 * this guard a redirect away from the tenant host would hand the token to whichever host
 * answered, and it would appear in that host's access log.
 *
 * The middleware is pushed onto the stack after the redirect middleware, which puts it below
 * that one once the stack is resolved. It therefore sees every request that actually goes out,
 * redirect hops included, and strips the token from any addressed elsewhere or sent over plain http.
 *
 * The weclapp REST API does not redirect in normal operation: an invoice PDF download, the
 * largest response this library handles, answers 200 directly. The guard is there for the case
 * where that changes, for instance if large files were moved behind a storage host.
 *
 * @example
 * $stack  = TokenHostGuard::stack('example.weclapp.com');
 * $client = new GuzzleClient(['handler' => $stack, 'headers' => [...]]);
 */
final class TokenHostGuard
{
    /**
     * The request header the weclapp API authenticates with.
     */
    public const HEADER = 'AuthenticationToken';

    /**
     * Build a Guzzle handler stack that drops the token header on requests to a foreign host or over plain http.
     *
     * @param string        $apiHost The tenant host, e.g. "example.weclapp.com".
     * @param callable|null $handler Optional inner handler. Tests pass a MockHandler here;
     *                               production leaves it null so Guzzle picks its own.
     */
    public static function stack(string $apiHost, ?callable $handler = null): HandlerStack
    {
        $stack = HandlerStack::create($handler);
        $stack->push(self::middleware($apiHost), 'weclapp_token_host_guard');

        return $stack;
    }

    /**
     * The middleware itself, exposed so it can be exercised without a network.
     *
     * @param string $apiHost The tenant host the token belongs to. Compared case-insensitively,
     *                        because host names are not case-sensitive.
     */
    public static function middleware(string $apiHost): callable
    {
        return Middleware::mapRequest(
            static fn (RequestInterface $request): RequestInterface =>
                $request->getUri()->getScheme() === 'https'
                    && strcasecmp($request->getUri()->getHost(), $apiHost) === 0
                    ? $request
                    : $request->withoutHeader(self::HEADER)
        );
    }
}
