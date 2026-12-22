<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Tests\Unit\Client;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use miralsoft\weclapp\api\Client\HttpClient;
use miralsoft\weclapp\api\Client\TokenHostGuard;
use miralsoft\weclapp\api\Config\WeclappConfig;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * The weclapp token is sent in a custom header, which Guzzle does not strip when a redirect
 * leaves the tenant host. These tests pin both halves of that: the leak is real without the
 * guard, and the guard closes it.
 */
class TokenHostGuardTest extends TestCase
{
    private const TENANT_HOST = 'example.weclapp.com';
    private const TOKEN       = 'fake-value'; // deliberately short: a long one trips the secret scan

    /**
     * @param list<Response>              $responses
     * @param array<int, array<string, mixed>> $history
     */
    private function send(HandlerStack $stack, array &$history): void
    {
        $stack->push(Middleware::history($history));

        (new GuzzleClient([
            'handler' => $stack,
            'headers' => [TokenHostGuard::HEADER => self::TOKEN],
        ]))->get('https://' . self::TENANT_HOST . '/webapp/api/v2/salesInvoice/id/1/downloadPdf');
    }

    /**
     * @return MockHandler A 302 away from the tenant host, then a 200 at the new host.
     */
    private function redirectingHandler(): MockHandler
    {
        return new MockHandler([
            new Response(302, ['Location' => 'https://files.example.net/invoice.pdf']),
            new Response(200, [], 'PDF-BYTES'),
        ]);
    }

    /**
     * Shows the defect the guard exists for. If Guzzle ever learns to strip custom headers on a
     * cross-host redirect this test fails, which is the signal that the guard can be dropped.
     */
    public function test_without_the_guard_the_token_reaches_the_redirect_target(): void
    {
        $history = [];
        $this->send(HandlerStack::create($this->redirectingHandler()), $history);

        self::assertCount(2, $history, 'the redirect was not followed');
        self::assertSame('files.example.net', $history[1]['request']->getUri()->getHost());
        self::assertSame(
            self::TOKEN,
            $history[1]['request']->getHeaderLine(TokenHostGuard::HEADER),
            'this assertion documents the leak: Guzzle forwards the custom header unchanged',
        );
    }

    public function test_the_guard_strips_the_token_on_the_cross_host_hop_only(): void
    {
        $history = [];
        $this->send(TokenHostGuard::stack(self::TENANT_HOST, $this->redirectingHandler()), $history);

        self::assertCount(2, $history, 'the redirect was not followed');

        self::assertSame(self::TENANT_HOST, $history[0]['request']->getUri()->getHost());
        self::assertSame(
            self::TOKEN,
            $history[0]['request']->getHeaderLine(TokenHostGuard::HEADER),
            'the first request goes to the tenant and must keep the token',
        );

        self::assertSame('files.example.net', $history[1]['request']->getUri()->getHost());
        self::assertSame(
            '',
            $history[1]['request']->getHeaderLine(TokenHostGuard::HEADER),
            'the redirect hop leaves the tenant and must not carry the token',
        );
    }

    public function test_the_guard_leaves_a_same_host_redirect_authenticated(): void
    {
        $handler = new MockHandler([
            new Response(302, ['Location' => 'https://' . self::TENANT_HOST . '/webapp/api/v2/elsewhere']),
            new Response(200, [], '{}'),
        ]);

        $history = [];
        $this->send(TokenHostGuard::stack(self::TENANT_HOST, $handler), $history);

        self::assertCount(2, $history);
        self::assertSame(self::TOKEN, $history[1]['request']->getHeaderLine(TokenHostGuard::HEADER));
    }

    public function test_the_host_comparison_ignores_case(): void
    {
        $history = [];
        $this->send(TokenHostGuard::stack(strtoupper(self::TENANT_HOST), $this->redirectingHandler()), $history);

        self::assertSame(self::TOKEN, $history[0]['request']->getHeaderLine(TokenHostGuard::HEADER));
    }

    /**
     * The guard is worthless if HttpClient does not install it, so this reads the client the
     * constructor actually builds rather than trusting the source.
     */
    public function test_http_client_installs_the_guard_on_its_default_guzzle_client(): void
    {
        $http = new HttpClient(new WeclappConfig(tenant: 'example', token: self::TOKEN));

        $guzzle = (new ReflectionClass($http))->getProperty('guzzle')->getValue($http);
        self::assertInstanceOf(GuzzleClient::class, $guzzle);

        $handler = $guzzle->getConfig('handler');
        self::assertInstanceOf(HandlerStack::class, $handler);
        self::assertStringContainsString(
            'weclapp_token_host_guard',
            (string) $handler,
            'HttpClient built a stack without the token guard',
        );
    }

    public function test_the_token_is_not_sent_over_an_unencrypted_connection(): void
    {
        $history = [];
        $this->send(TokenHostGuard::stack(self::TENANT_HOST, new MockHandler([
            new Response(302, ['Location' => 'http://' . self::TENANT_HOST . '/invoice.pdf']),
            new Response(200),
        ])), $history);

        self::assertCount(2, $history, 'the redirect was not followed');
        self::assertTrue($history[0]['request']->hasHeader(TokenHostGuard::HEADER));
        self::assertSame('http', $history[1]['request']->getUri()->getScheme());
        self::assertFalse($history[1]['request']->hasHeader(TokenHostGuard::HEADER));
    }
}
