<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Tests\Unit\Resource;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use miralsoft\weclapp\api\Client\HttpClient;
use miralsoft\weclapp\api\Client\RateLimiter;
use miralsoft\weclapp\api\Client\WeclappClient;
use miralsoft\weclapp\api\Config\WeclappConfig;
use miralsoft\weclapp\api\Exception\NotFoundException;
use miralsoft\weclapp\api\Exception\OptimisticLockException;
use miralsoft\weclapp\api\Exception\ServerException;
use miralsoft\weclapp\api\Resource\CustomAttributeDefinitionResource;
use miralsoft\weclapp\api\Resource\DocumentResource;
use miralsoft\weclapp\api\Resource\PurchaseInvoiceResource;
use miralsoft\weclapp\api\Resource\QuotationResource;
use miralsoft\weclapp\api\Resource\TaskResource;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * What must not happen twice, and what must not happen at all.
 */
final class WriteSafetyTest extends TestCase
{
    /**
     * @param list<Response> $responses
     * @param array<int, array<string, mixed>> $history
     */
    private function http(array $responses, array &$history): HttpClient
    {
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($history));

        return new HttpClient(
            new WeclappConfig(tenant: 'test', token: 'fake-value'),
            new GuzzleClient(['handler' => $stack, 'http_errors' => false]),
        );
    }

    /**
     * @return array<string, array{class-string, callable}>
     */
    public static function creatingRequests(): array
    {
        return [
            'create' => [
                PurchaseInvoiceResource::class,
                static fn (PurchaseInvoiceResource $r) => $r->create(['invoiceNumber' => '1']),
            ],
            'createSalesOrder' => [
                QuotationResource::class,
                static fn (QuotationResource $r) => $r->convertToSalesOrder('1'),
            ],
            'document upload' => [
                DocumentResource::class,
                static fn (DocumentResource $r) => $r->upload('1', 'salesInvoice', 'a.pdf', 'content'),
            ],
            'document version' => [
                DocumentResource::class,
                static fn (DocumentResource $r) => $r->uploadVersion('salesInvoice.1.2', 'content'),
            ],
        ];
    }

    /**
     * A 502 may come from a gateway in front of a weclapp that did store the record.
     *
     * @param class-string $class
     */
    #[DataProvider('creatingRequests')]
    public function test_a_creating_request_is_sent_once_when_the_server_fails(string $class, callable $call): void
    {
        $history  = [];
        $http     = $this->http([new Response(502), new Response(201, [], '{"id":"2"}')], $history);
        $resource = new $class($http, new RateLimiter(maxRetries: 3, baseDelayMs: 0));

        try {
            $call($resource);
            self::fail('the server error has to reach the caller');
        } catch (ServerException $e) {
            self::assertSame(502, $e->getStatusCode());
        }

        self::assertCount(1, $history);
        self::assertSame('POST', $history[0]['request']->getMethod());
    }

    public function test_reads_updates_and_dry_runs_are_still_repeated(): void
    {
        $calls = [
            'find'    => static fn (PurchaseInvoiceResource $r) => $r->find('1'),
            'update'  => static fn (PurchaseInvoiceResource $r) => $r->update('1', ['version' => '0']),
            'dry run' => static fn (PurchaseInvoiceResource $r) => $r->withDryRun()->create(['a' => 'b']),
        ];

        foreach ($calls as $name => $call) {
            $history = [];
            $http    = $this->http([new Response(502), new Response(200, [], '{"id":"2"}')], $history);

            $call(new PurchaseInvoiceResource($http, new RateLimiter(maxRetries: 3, baseDelayMs: 0)));

            self::assertCount(2, $history, $name);
        }
    }

    public function test_a_dry_run_on_documents_is_sent_as_one(): void
    {
        $history = [];
        $http    = $this->http([new Response(200, [], '{"id":"1"}'), new Response(200)], $history);
        $dry     = (new DocumentResource($http, new RateLimiter(maxRetries: 0)))->withDryRun();

        $dry->update('salesInvoice.1.2', ['name' => 'x']);
        $dry->delete('salesInvoice.1.2');

        self::assertSame('PUT', $history[0]['request']->getMethod());
        self::assertSame('DELETE', $history[1]['request']->getMethod());
        foreach ([0, 1] as $i) {
            self::assertSame('dryRun=true', $history[$i]['request']->getUri()->getQuery());
        }
    }

    public function test_the_client_applies_it_to_every_resource(): void
    {
        $history = [];
        $stack   = HandlerStack::create(new MockHandler([new Response(500), new Response(201, [], '{"id":"2"}')]));
        $stack->push(Middleware::history($history));
        $client  = new WeclappClient(
            new WeclappConfig(tenant: 'test', token: 'fake-value', maxRetries: 3),
            guzzle: new GuzzleClient(['handler' => $stack, 'http_errors' => false]),
        );

        $this->expectException(ServerException::class);
        try {
            $client->timeRecords()->create(['userId' => '1']);
        } finally {
            self::assertCount(1, $history);
        }
    }

    /**
     * @return array<string, array{class-string, callable}>
     */
    public static function operationsWithoutDryRun(): array
    {
        return array_diff_key(self::creatingRequests(), ['create' => 1]) + [
            'updateOrder' => [
                CustomAttributeDefinitionResource::class,
                static fn (CustomAttributeDefinitionResource $r) => $r->updateOrder('salesOrder', []),
            ],
        ];
    }

    /**
     * @param class-string $class
     */
    #[DataProvider('operationsWithoutDryRun')]
    public function test_an_operation_without_a_dry_run_is_refused_and_not_sent(string $class, callable $call): void
    {
        $history  = [];
        $resource = new $class($this->http([new Response(200, [], '{}')], $history), new RateLimiter(0, 0));

        try {
            $call($resource->withDryRun());
            self::fail('the operation has to be refused');
        } catch (\LogicException $e) {
            self::assertStringContainsString('dry run', $e->getMessage());
        }

        self::assertCount(0, $history);
    }

    /**
     * @param list<int> $statuses
     */
    private function tasks(array $statuses): TaskResource
    {
        $history = [];
        $answers = array_map(static fn (int $status): Response => new Response($status, [], '{}'), $statuses);

        return new TaskResource($this->http($answers, $history), new RateLimiter(maxRetries: 3, baseDelayMs: 0));
    }

    public function test_a_conflict_after_a_repeated_update_says_that_the_first_attempt_may_have_been_stored(): void
    {
        try {
            $this->tasks([502, 409])->update('1', ['version' => '1']);
            self::fail('no exception');
        } catch (OptimisticLockException $e) {
            self::assertInstanceOf(ServerException::class, $e->getPrevious());
            self::assertStringContainsString('HTTP 502', $e->getMessage());
        }
    }

    public function test_an_ordinary_conflict_is_reported_as_before(): void
    {
        try {
            $this->tasks([409])->update('1', ['version' => '1']);
            self::fail('no exception');
        } catch (OptimisticLockException $e) {
            self::assertNull($e->getPrevious());
        }
    }

    public function test_a_record_gone_after_a_repeated_delete_counts_as_deleted(): void
    {
        $this->expectNotToPerformAssertions();

        $this->tasks([502, 404])->delete('1');
    }

    public function test_deleting_an_unknown_record_still_raises_an_exception(): void
    {
        $this->expectException(NotFoundException::class);

        $this->tasks([404])->delete('1');
    }

    public function test_a_repeated_dry_run_delete_of_an_unknown_record_raises_an_exception(): void
    {
        $this->expectException(NotFoundException::class);

        $this->tasks([502, 404])->withDryRun()->delete('1');
    }
}
