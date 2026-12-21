<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Tests\Unit\Resource;

use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Middleware;
use GuzzleHttp\Psr7\Response;
use miralsoft\weclapp\api\Client\WeclappClient;
use miralsoft\weclapp\api\Config\WeclappConfig;
use miralsoft\weclapp\api\DTO\AbstractLookupDTO;
use miralsoft\weclapp\api\Resource\AbstractLookupResource;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * The seven simple lookup tables added in 2.2.0. They share one DTO base and one resource base,
 * so these tests check the shared behaviour once and then check that every one of the seven is
 * wired to the right endpoint and the right DTO.
 *
 * The field set comes from live records: the specification describes none of these entities.
 */
class LookupResourcesTest extends TestCase
{
    /**
     * Accessor on WeclappClient, endpoint, DTO class.
     *
     * @return array<string, array{string, string, class-string}>
     */
    public static function lookups(): array
    {
        $dto = 'miralsoft\weclapp\api\DTO\\';

        return [
            'companySize'      => ['companySizes', 'companySize', $dto . 'CompanySizeDTO'],
            'customerCategory' => ['customerCategories', 'customerCategory', $dto . 'CustomerCategoryDTO'],
            'leadRating'       => ['leadRatings', 'leadRating', $dto . 'LeadRatingDTO'],
            'leadSource'       => ['leadSources', 'leadSource', $dto . 'LeadSourceDTO'],
            'legalForm'        => ['legalForms', 'legalForm', $dto . 'LegalFormDTO'],
            'sector'           => ['sectors', 'sector', $dto . 'SectorDTO'],
            'title'            => ['titles', 'title', $dto . 'TitleDTO'],
        ];
    }

    /**
     * @param list<Response> $responses
     * @param array<int, array<string, mixed>> $history
     */
    private function makeClient(array $responses, array &$history): WeclappClient
    {
        $stack = HandlerStack::create(new MockHandler($responses));
        $stack->push(Middleware::history($history));

        return new WeclappClient(
            new WeclappConfig(tenant: 'test', token: 'test-token', maxRetries: 0),
            guzzle: new GuzzleClient(['handler' => $stack, 'http_errors' => false]),
        );
    }

    /**
     * @return array<string, mixed>
     */
    private function row(string $id, string $name, bool $active = true, int $position = 1): array
    {
        return [
            'id'               => $id,
            'version'          => '3',
            'createdDate'      => 1576627200000,
            'lastModifiedDate' => 1576713600000,
            'name'             => $name,
            'active'           => $active,
            'positionNumber'   => $position,
        ];
    }

    #[DataProvider('lookups')]
    public function test_each_lookup_reads_its_own_endpoint_and_returns_its_own_dto(
        string $accessor,
        string $endpoint,
        string $dtoClass,
    ): void {
        $history = [];
        $client  = $this->makeClient(
            [new Response(200, [], (string) json_encode(['result' => [$this->row('7', 'An entry')]]))],
            $history,
        );

        $resource = $client->$accessor();
        self::assertInstanceOf(AbstractLookupResource::class, $resource);

        $items = $resource->listAll();

        self::assertCount(1, $items);
        self::assertInstanceOf($dtoClass, $items[0]);
        self::assertInstanceOf(AbstractLookupDTO::class, $items[0]);
        self::assertStringContainsString('/' . $endpoint, (string) $history[0]['request']->getUri()->getPath());
    }

    public function test_it_maps_every_field_a_live_record_carries(): void
    {
        $history = [];
        $client  = $this->makeClient(
            [new Response(200, [], (string) json_encode($this->row('700014', 'Land- und Forstwirtschaft', true, 1)))],
            $history,
        );

        $sector = $client->sectors()->find('700014');

        self::assertSame('700014', $sector->id);
        self::assertSame('3', $sector->version);
        self::assertSame('Land- und Forstwirtschaft', $sector->name);
        self::assertTrue($sector->active);
        self::assertSame(1, $sector->positionNumber);
        self::assertSame(1576627200000, $sector->createdDate);
        self::assertSame('2019-12-18', $sector->getCreatedAt()?->format('Y-m-d'));
        self::assertSame('2019-12-19', $sector->getLastModifiedAt()?->format('Y-m-d'));
    }

    public function test_an_inactive_entry_is_read_as_inactive(): void
    {
        $history = [];
        $client  = $this->makeClient(
            [new Response(200, [], (string) json_encode($this->row('9', 'Retired', false, 4)))],
            $history,
        );

        self::assertFalse($client->leadSources()->find('9')->active);
    }

    /**
     * findActive() has to ask the API to filter, not filter afterwards: the whole point is not to
     * read retired entries. The query string is therefore part of the contract.
     */
    public function test_find_active_asks_the_api_for_active_entries_in_position_order(): void
    {
        $history = [];
        $client  = $this->makeClient(
            [new Response(200, [], (string) json_encode(['result' => [$this->row('1', 'Still offered')]]))],
            $history,
        );

        $client->legalForms()->findActive();

        $query = (string) $history[0]['request']->getUri()->getQuery();
        self::assertStringContainsString('active-eq=true', $query);
        self::assertStringContainsString('sort=positionNumber', $query);
    }

    /**
     * asMap() deliberately does not filter: a record written years ago may point at an entry that
     * has since been retired, and a map that left it out would resolve it to nothing.
     */
    public function test_as_map_returns_id_to_name_and_includes_retired_entries(): void
    {
        $history = [];
        $client  = $this->makeClient(
            [new Response(200, [], (string) json_encode(['result' => [
                $this->row('1', 'Messe', true, 1),
                $this->row('2', 'Altbestand', false, 2),
            ]]))],
            $history,
        );

        self::assertSame(['1' => 'Messe', '2' => 'Altbestand'], $client->leadSources()->asMap());
        self::assertStringNotContainsString('active-eq', (string) $history[0]['request']->getUri()->getQuery());
    }

    public function test_a_missing_field_does_not_break_hydration(): void
    {
        $history = [];
        $client  = $this->makeClient([new Response(200, [], (string) json_encode(['id' => '5']))], $history);

        $title = $client->titles()->find('5');

        self::assertSame('5', $title->id);
        self::assertSame('', $title->name);
        self::assertFalse($title->active);
        self::assertSame(0, $title->positionNumber);
    }
}
