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
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * The six classification tables added in 2.2.0.
 *
 * Three of them share the shape of every other simple lookup table and extend AbstractLookupDTO.
 * The other three do not, and each for its own reason: the two rating tables carry a description
 * of what the grade means, and a sales stage carries a win probability instead of an active flag
 * and a sort position. These tests pin that difference down, because it is the only thing that
 * decides whether a table may extend the shared base.
 *
 * The field sets come from live records. The specification describes only one of these entities,
 * `salesStage`, and there it agrees with the records.
 */
class ClassificationResourcesTest extends TestCase
{
    /**
     * Accessor on WeclappClient, endpoint, DTO class.
     *
     * @return array<string, array{string, string, class-string}>
     */
    public static function tables(): array
    {
        $dto = 'miralsoft\weclapp\api\DTO\\';

        return [
            'crmCallCategory'        => ['crmCallCategories', 'crmCallCategory', $dto . 'CrmCallCategoryDTO'],
            'crmEventCategory'       => ['crmEventCategories', 'crmEventCategory', $dto . 'CrmEventCategoryDTO'],
            'customerLeadLossReason' => [
                'customerLeadLossReasons',
                'customerLeadLossReason',
                $dto . 'CustomerLeadLossReasonDTO',
            ],
            'articleRating'          => ['articleRatings', 'articleRating', $dto . 'ArticleRatingDTO'],
            'partyRating'            => ['partyRatings', 'partyRating', $dto . 'PartyRatingDTO'],
            'salesStage'             => ['salesStages', 'salesStage', $dto . 'SalesStageDTO'],
        ];
    }

    /**
     * The three that share the base, and so must keep sharing it.
     *
     * @return array<string, array{string, string}>
     */
    public static function sharedShapeTables(): array
    {
        return [
            'crmCallCategory'        => ['crmCallCategories', 'CrmCallCategoryDTO'],
            'crmEventCategory'       => ['crmEventCategories', 'CrmEventCategoryDTO'],
            'customerLeadLossReason' => ['customerLeadLossReasons', 'CustomerLeadLossReasonDTO'],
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
            new WeclappConfig(tenant: 'test', token: 'fake-value', maxRetries: 0),
            guzzle: new GuzzleClient(['handler' => $stack, 'http_errors' => false]),
        );
    }

    /**
     * @param array<string, mixed> $payload
     * @param array<int, array<string, mixed>> $history
     */
    private function clientFor(array $payload, array &$history): WeclappClient
    {
        return $this->makeClient([new Response(200, [], (string) json_encode($payload))], $history);
    }

    /**
     * @param list<array<string, mixed>> $rows
     * @param array<int, array<string, mixed>> $history
     */
    private function clientForList(array $rows, array &$history): WeclappClient
    {
        return $this->makeClient(
            [new Response(200, [], (string) json_encode(['result' => $rows]))],
            $history,
        );
    }

    #[DataProvider('tables')]
    public function test_each_table_reads_its_own_endpoint_and_returns_its_own_dto(
        string $accessor,
        string $endpoint,
        string $dtoClass,
    ): void {
        $history = [];
        $client  = $this->clientFor(['id' => '1', 'version' => '1'], $history);

        $dto = $client->$accessor()->find('1');

        self::assertInstanceOf($dtoClass, $dto);
        self::assertSame('1', $dto->id);
        self::assertStringContainsString(
            '/' . $endpoint . '/id/1',
            (string) $history[0]['request']->getUri()->getPath(),
        );
    }

    #[DataProvider('sharedShapeTables')]
    public function test_a_table_of_the_shared_shape_extends_the_shared_base(
        string $accessor,
        string $dtoClass,
    ): void {
        $history = [];
        $client  = $this->clientFor([
            'id'             => '700013',
            'version'        => '0',
            'active'         => true,
            'createdDate'    => 1576627200000,
            'lastModifiedDate' => 1576627200000,
            'name'           => 'Administrative',
            'positionNumber' => 1,
        ], $history);

        $entry = $client->$accessor()->find('700013');

        self::assertInstanceOf(AbstractLookupDTO::class, $entry);
        self::assertSame('miralsoft\weclapp\api\DTO\\' . $dtoClass, $entry::class);
        self::assertSame('Administrative', $entry->name);
        self::assertTrue($entry->active);
        self::assertSame(1, $entry->positionNumber);
    }

    #[DataProvider('sharedShapeTables')]
    public function test_a_table_of_the_shared_shape_filters_on_active_and_sorts_by_position(
        string $accessor,
    ): void {
        $history = [];
        $client  = $this->clientForList([], $history);

        $client->$accessor()->findActive();

        $query = urldecode((string) $history[0]['request']->getUri()->getQuery());
        self::assertStringContainsString('active-eq=true', $query);
        self::assertStringContainsString('sort=positionNumber', $query);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function ratingTables(): array
    {
        return ['articleRating' => ['articleRatings'], 'partyRating' => ['partyRatings']];
    }

    #[DataProvider('ratingTables')]
    public function test_a_rating_carries_the_description_that_keeps_it_off_the_shared_base(
        string $accessor,
    ): void {
        $history = [];
        $client  = $this->clientFor([
            'id'               => '700049',
            'version'          => '0',
            'active'           => true,
            'createdDate'      => 1701209600000,
            'lastModifiedDate' => 1701209600000,
            'name'             => 'A',
            'description'      => 'very important',
            'positionNumber'   => 1,
        ], $history);

        $rating = $client->$accessor()->find('700049');

        self::assertNotInstanceOf(AbstractLookupDTO::class, $rating);
        self::assertSame('A', $rating->name);
        self::assertSame('very important', $rating->description);
        self::assertTrue($rating->active);
        self::assertSame(1, $rating->positionNumber);
    }

    #[DataProvider('ratingTables')]
    public function test_a_rating_table_offers_the_same_two_lookups_as_the_shared_base(
        string $accessor,
    ): void {
        $history = [];
        $client  = $this->clientForList([], $history);

        $client->$accessor()->findActive();

        $query = urldecode((string) $history[0]['request']->getUri()->getQuery());
        self::assertStringContainsString('active-eq=true', $query);
        self::assertStringContainsString('sort=positionNumber', $query);
    }

    #[DataProvider('ratingTables')]
    public function test_a_rating_map_keeps_the_grades_that_were_retired(string $accessor): void
    {
        $history = [];
        $client  = $this->clientForList([
            ['id' => '1', 'name' => 'A', 'active' => true, 'positionNumber' => 1],
            ['id' => '2', 'name' => 'C', 'active' => false, 'positionNumber' => 3],
        ], $history);

        $map = $client->$accessor()->asMap();

        self::assertSame(['1' => 'A', '2' => 'C'], $map);
        self::assertStringNotContainsString(
            'active-eq',
            urldecode((string) $history[0]['request']->getUri()->getQuery()),
            'a map that left out a retired grade would resolve an older record to nothing',
        );
    }

    public function test_a_sales_stage_carries_a_probability_instead_of_a_flag_and_a_position(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id'               => '700015',
            'version'          => '0',
            'createdDate'      => 1576627200000,
            'lastModifiedDate' => 1576627200000,
            'name'             => 'Lost',
            'probability'      => 0,
        ], $history);

        $stage = $client->salesStages()->find('700015');

        self::assertNotInstanceOf(AbstractLookupDTO::class, $stage);
        self::assertSame('Lost', $stage->name);
        self::assertSame(0, $stage->probability);
        $fields = array_map(
            static fn(\ReflectionProperty $p): string => $p->getName(),
            (new \ReflectionClass($stage))->getProperties(),
        );
        sort($fields);
        self::assertSame(
            ['createdDate', 'id', 'lastModifiedDate', 'name', 'probability', 'version'],
            $fields,
            'a sales stage has neither the active flag nor the sort position the other tables carry',
        );
    }

    public function test_a_classification_turns_its_timestamps_into_dates(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id'               => '700015',
            'version'          => '0',
            'createdDate'      => 1576627200000,
            'lastModifiedDate' => 1576627200000,
            'name'             => 'Lost',
            'probability'      => 0,
        ], $history);

        $stage = $client->salesStages()->find('700015');

        self::assertSame('2019-12-18', $stage->getCreatedAt()?->format('Y-m-d'));
        self::assertSame('2019-12-18', $stage->getLastModifiedAt()?->format('Y-m-d'));
    }
}
