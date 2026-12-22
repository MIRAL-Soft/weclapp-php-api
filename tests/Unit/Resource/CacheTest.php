<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Tests\Unit\Resource;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\Response;
use miralsoft\weclapp\api\Client\WeclappClient;
use miralsoft\weclapp\api\Config\WeclappConfig;
use miralsoft\weclapp\api\Query\QueryBuilder;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\SimpleCache\CacheInterface;

/**
 * Who gets to see what from the cache, and when it is let go.
 *
 * Every response carries another ID, so that an ID seen twice can only have come from the cache.
 */
final class CacheTest extends TestCase
{
    /**
     * An in-memory cache that shows its entries.
     */
    private function cache(): CacheInterface
    {
        return new class implements CacheInterface {
            /** @var array<string, mixed> */
            public array $entries = [];

            public function get(string $key, mixed $default = null): mixed
            {
                return $this->entries[$key] ?? $default;
            }

            public function set(string $key, mixed $value, \DateInterval|int|null $ttl = null): bool
            {
                $this->entries[$key] = $value;

                return true;
            }

            public function delete(string $key): bool
            {
                unset($this->entries[$key]);

                return true;
            }

            public function clear(): bool
            {
                $this->entries = [];

                return true;
            }

            public function getMultiple(iterable $keys, mixed $default = null): iterable
            {
                return [];
            }

            public function setMultiple(iterable $values, \DateInterval|int|null $ttl = null): bool
            {
                return true;
            }

            public function deleteMultiple(iterable $keys): bool
            {
                return true;
            }

            public function has(string $key): bool
            {
                return array_key_exists($key, $this->entries);
            }
        };
    }

    /**
     * @param list<string> $ids One response per ID, in this order.
     */
    private function client(CacheInterface $cache, array $ids, string $tenant = 'a', string $token = 't'): WeclappClient
    {
        $responses = array_map(
            static fn (string $id): Response => new Response(
                200,
                [],
                (string) json_encode(['result' => [['id' => $id]]]),
            ),
            $ids,
        );

        return new WeclappClient(
            new WeclappConfig(tenant: $tenant, token: $token, maxRetries: 0),
            guzzle: new GuzzleClient([
                'handler'     => HandlerStack::create(new MockHandler($responses)),
                'http_errors' => false,
            ]),
            cache: $cache,
        );
    }

    public function test_the_same_client_is_served_from_the_cache(): void
    {
        $client = $this->client($this->cache(), ['1', '2']);

        self::assertSame('1', $client->notifications()->findUnread()[0]->id);
        self::assertSame('1', $client->notifications()->findUnread()[0]->id);
    }

    public function test_clients_of_different_tenants_do_not_share_entries(): void
    {
        $cache = $this->cache();

        self::assertSame('1', $this->client($cache, ['1'], tenant: 'a')->customers()->listAll()[0]->id);
        self::assertSame('2', $this->client($cache, ['2'], tenant: 'b')->customers()->listAll()[0]->id);
    }

    public function test_users_of_one_tenant_do_not_share_entries(): void
    {
        $cache = $this->cache();

        self::assertSame('1', $this->client($cache, ['1'], token: 't1')->notifications()->findUnread()[0]->id);
        self::assertSame('2', $this->client($cache, ['2'], token: 't2')->notifications()->findUnread()[0]->id);
    }

    public function test_clear_cache_also_drops_the_results_of_filtered_queries_and_lookups(): void
    {
        $client = $this->client($this->cache(), ['1', '2', '3', '4']);
        $query  = QueryBuilder::new()->filterEq('entityName', 'party');

        self::assertSame('1', $client->notifications()->findUnread()[0]->id);
        self::assertSame('2', $client->notifications()->listAll($query)[0]->id);

        $client->notifications()->clearCache();

        self::assertSame('3', $client->notifications()->findUnread()[0]->id);
        self::assertSame('4', $client->notifications()->listAll($query)[0]->id);
        self::assertSame('3', $client->notifications()->findUnread()[0]->id, 'and caching goes on afterwards');
    }

    public function test_clear_cache_with_a_query_drops_only_that_result(): void
    {
        $client = $this->client($this->cache(), ['1', '2', '3']);
        $query  = QueryBuilder::new()->filterEq('entityName', 'party');

        $client->notifications()->listAll();
        $client->notifications()->listAll($query);
        $client->notifications()->clearCache($query);

        self::assertSame('1', $client->notifications()->listAll()[0]->id);
        self::assertSame('3', $client->notifications()->listAll($query)[0]->id);
    }

    public function test_clear_cache_reaches_resources_on_the_same_endpoint_and_no_others(): void
    {
        $client = $this->client($this->cache(), ['1', '2', '3']);

        $client->parties()->listAll();
        $client->taxes()->listAll();
        $client->customers()->clearCache();

        self::assertSame('2', $client->taxes()->listAll()[0]->id, 'another endpoint stays cached');
        self::assertSame('3', $client->parties()->listAll()[0]->id, 'customers are parties');
    }

    public function test_clear_cache_leaves_other_tenants_alone(): void
    {
        $cache = $this->cache();
        $a     = $this->client($cache, ['1', '2'], tenant: 'a');
        $b     = $this->client($cache, ['3'], tenant: 'b');

        $a->taxes()->listAll();
        $b->taxes()->clearCache();

        self::assertSame('1', $a->taxes()->listAll()[0]->id);
    }

    public function test_without_cache_neither_reads_nor_writes_it(): void
    {
        $cache  = $this->cache();
        $client = $this->client($cache, ['1', '2', '3']);

        self::assertSame('1', $client->customers()->withoutCache()->listAll()[0]->id);
        self::assertSame([], $cache->entries);

        $client->customers()->listAll();
        self::assertSame('3', $client->customers()->withoutCache()->listAll()[0]->id);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function sensitiveResources(): array
    {
        $accessors = [
            'employees', 'attendances', 'timeRecords', 'calendarEvents', 'bankAccounts',
            'bankTransactions', 'sepaDirectDebitMandates',
        ];

        return array_combine($accessors, array_map(static fn (string $a): array => [$a], $accessors));
    }

    #[DataProvider('sensitiveResources')]
    public function test_sensitive_records_never_reach_the_cache(string $accessor): void
    {
        $cache  = $this->cache();
        $client = $this->client($cache, ['1', '2']);

        self::assertSame('1', $client->{$accessor}()->listAll()[0]->id);
        self::assertSame('2', $client->{$accessor}()->listAll()[0]->id);
        self::assertSame([], $cache->entries);
    }

    /**
     * PSR-16 guarantees keys of up to 64 characters out of A-Z, a-z, 0-9, _ and the dot.
     */
    public function test_keys_are_portable_and_give_nothing_away(): void
    {
        $cache  = $this->cache();
        $client = $this->client($cache, ['1'], tenant: 'some-tenant', token: 'fake-value');

        $client->customAttributeDefinitions()->listAll(QueryBuilder::new()->filterEq('attributeKey', 'secret'));
        $client->customAttributeDefinitions()->clearCache();

        self::assertCount(2, $cache->entries);
        foreach (array_keys($cache->entries) as $key) {
            self::assertMatchesRegularExpression('/^[A-Za-z0-9_.]{1,64}$/', $key);
            self::assertStringNotContainsString('some-tenant', $key);
            self::assertStringNotContainsString('fake-value', $key);
        }
    }

    /**
     * The first call finds nothing and creates. Were its empty result cached, the second would create
     * again.
     */
    public function test_ensuring_a_definition_or_a_webhook_twice_creates_it_once(): void
    {
        $hook = ['id' => '2', 'entityName' => 'party', 'url' => 'https://example.com', 'atCreate' => true,
            'requestMethod' => 'POST'];
        $definition = ['id' => '1', 'attributeKey' => 'k', 'entities' => ['salesOrder']];
        $history    = [];
        $stack      = HandlerStack::create(new MockHandler(array_map(
            static fn (array $body): Response => new Response(200, [], (string) json_encode($body)),
            [['result' => []], $definition, ['result' => [$definition]], ['result' => []], $hook, ['result' => [$hook]]],
        )));
        $stack->push(\GuzzleHttp\Middleware::history($history));
        $client = new WeclappClient(
            new WeclappConfig(tenant: 'a', token: 't', maxRetries: 0),
            guzzle: new GuzzleClient(['handler' => $stack, 'http_errors' => false]),
            cache: $this->cache(),
        );

        foreach ([1, 2] as $_) {
            self::assertSame('1', $client->customAttributeDefinitions()->ensure('salesOrder', 'k', 'K')->id);
        }
        foreach ([1, 2] as $_) {
            self::assertSame('2', $client->webhooks()->ensureSubscription('party', 'https://example.com', true)->id);
        }

        self::assertSame(
            ['GET', 'POST', 'GET', 'GET', 'POST', 'GET'],
            array_map(static fn (array $h): string => $h['request']->getMethod(), $history),
        );
    }
}
