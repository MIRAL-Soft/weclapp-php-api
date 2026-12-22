<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Tests\Unit\Client;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use miralsoft\weclapp\api\Client\HttpClient;
use miralsoft\weclapp\api\Client\RateLimiter;
use miralsoft\weclapp\api\Client\WeclappClient;
use miralsoft\weclapp\api\Config\WeclappConfig;
use miralsoft\weclapp\api\Exception\AuthenticationException;
use miralsoft\weclapp\api\Exception\NotFoundException;
use miralsoft\weclapp\api\Exception\RateLimitException;
use miralsoft\weclapp\api\Exception\ServerException;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Resource\SalesInvoiceResource;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

final class HttpClientTest extends TestCase
{
    /**
     * @param list<Response> $responses
     * @param array<int, array<string, mixed>> $history
     */
    private function http(array $responses, array &$history = []): HttpClient
    {
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($history));

        return new HttpClient(
            new WeclappConfig(tenant: 'test', token: 'fake-value'),
            new GuzzleClient(['handler' => $stack, 'http_errors' => false]),
        );
    }

    public function test_a_download_returns_the_bytes_unchanged(): void
    {
        self::assertSame("%PDF-1.4\0\xFF", $this->http([new Response(200, [], "%PDF-1.4\0\xFF")])->getBinary('x'));
    }

    /**
     * The 404 body is what the live API answers to the download of an unknown invoice.
     *
     * @return array<string, array{int, string, class-string}>
     */
    public static function failures(): array
    {
        return [
            '401' => [401, '{"error":"unauthorized"}', AuthenticationException::class],
            '404' => [404, '{"title":"resource not found"}', NotFoundException::class],
            '429' => [429, '', RateLimitException::class],
            '502' => [502, '<html>Bad gateway</html>', ServerException::class],
            '204' => [204, '', WeclappApiException::class],
        ];
    }

    /**
     * @param class-string<\Throwable> $exception
     */
    #[DataProvider('failures')]
    public function test_a_failed_download_is_not_returned_as_a_file(int $status, string $body, string $exception): void
    {
        $this->expectException($exception);

        $this->http([new Response($status, [], $body)])->getBinary('salesInvoice/id/1/downloadLatestSalesInvoicePdf');
    }

    public function test_a_download_is_repeated_after_a_server_error(): void
    {
        $history  = [];
        $http     = $this->http([new Response(502), new Response(200, [], 'PDF')], $history);
        $resource = new SalesInvoiceResource($http, new RateLimiter(maxRetries: 3, baseDelayMs: 0));

        self::assertSame('PDF', $resource->getPdf('1'));
        self::assertCount(2, $history);
    }

    public function test_the_token_does_not_appear_when_a_client_is_dumped(): void
    {
        $client = new WeclappClient(new WeclappConfig(tenant: 'test', token: 'fake-value'));
        ob_start();
        var_dump($client);
        $dump = print_r($client, true) . ob_get_clean();

        self::assertStringContainsString('REDACTED', $dump);
        self::assertStringNotContainsString('fake-value', $dump);
    }

    public function test_redirects_are_followed_to_https_only(): void
    {
        $http   = new HttpClient(new WeclappConfig(tenant: 'test', token: 'fake-value'));
        $guzzle = (new ReflectionProperty($http, 'guzzle'))->getValue($http);
        $config = (new ReflectionProperty($guzzle, 'config'))->getValue($guzzle);

        self::assertSame(['https'], $config['allow_redirects']['protocols']);
    }
}
