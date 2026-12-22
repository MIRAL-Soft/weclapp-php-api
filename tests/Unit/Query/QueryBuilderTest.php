<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Tests\Unit\Query;

use miralsoft\weclapp\api\Query\FilterOperator;
use miralsoft\weclapp\api\Query\QueryBuilder;
use DateTime;
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

/**
 * Unit tests for QueryBuilder.
 */
class QueryBuilderTest extends TestCase
{
    public function test_builds_empty_query_with_defaults(): void
    {
        $query = QueryBuilder::new()->build();

        self::assertStringContainsString('page=1', $query);
        self::assertStringContainsString('pageSize=50', $query);
    }

    public function test_builds_eq_filter(): void
    {
        $query = QueryBuilder::new()
            ->filterEq('active', true)
            ->build();

        self::assertStringContainsString('active-eq=true', $query);
    }

    public function test_builds_ilike_filter(): void
    {
        $query = QueryBuilder::new()
            ->filterIlike('company', 'acme')
            ->build();

        self::assertStringContainsString('company-ilike=acme', $query);
    }

    public function test_builds_gt_filter(): void
    {
        $query = QueryBuilder::new()
            ->filterGt('createdDate', 1711400000000)
            ->build();

        self::assertStringContainsString('createdDate-gt=1711400000000', $query);
    }

    public function test_modified_since_with_datetime(): void
    {
        $dt    = new DateTime('2024-01-01 00:00:00');
        $query = QueryBuilder::new()->modifiedSince($dt)->build();

        // For whole-second DateTimes the ms component is 0; use the canonical formula.
        $expectedMs = (int) $dt->format('U') * 1000 + (int) $dt->format('v');
        self::assertStringContainsString('lastModifiedDate-gt=' . $expectedMs, $query);
    }

    /**
     * Core round-trip test: a millisecond-precise epoch value must survive the
     * DateTimeImmutable → toEpochMs() → query string round-trip without loss.
     *
     * Acceptance criterion from consumer ticket:
     *   $ms = 1779799373074;
     *   $dt = DateTimeImmutable::createFromFormat('U.u', sprintf('%d.%03d', intdiv($ms,1000), $ms%1000));
     *   assert(toEpochMs($dt) === $ms);
     */
    public function test_modified_since_preserves_sub_second_precision(): void
    {
        $ms = 1779799373074;
        $dt = DateTimeImmutable::createFromFormat(
            'U.u',
            sprintf('%d.%03d', intdiv($ms, 1000), $ms % 1000)
        );

        $query = QueryBuilder::new()->modifiedSince($dt)->build();

        self::assertStringContainsString('lastModifiedDate-gt=' . $ms, $query);
    }

    /**
     * Verify that createdSince() also honours sub-second precision (same code path,
     * different field name: explicit test keeps coverage orthogonal).
     */
    public function test_created_since_with_sub_second_datetime(): void
    {
        $ms = 1711400000512; // 512 ms
        $dt = DateTimeImmutable::createFromFormat(
            'U.u',
            sprintf('%d.%03d', intdiv($ms, 1000), $ms % 1000)
        );

        $query = QueryBuilder::new()->createdSince($dt)->build();

        self::assertStringContainsString('createdDate-gt=' . $ms, $query);
    }

    /**
     * An integer epoch value (already in ms) must pass through toEpochMs() unchanged
     * regardless of whether it has a non-zero millisecond component.
     */
    public function test_modified_since_with_epoch_ms_preserves_milliseconds(): void
    {
        $ms    = 1779799373074;
        $query = QueryBuilder::new()->modifiedSince($ms)->build();

        self::assertStringContainsString('lastModifiedDate-gt=' . $ms, $query);
    }

    public function test_builds_sort_asc(): void
    {
        $query = QueryBuilder::new()->sort('company')->build();

        self::assertStringContainsString('sort=company', $query);
    }

    public function test_builds_sort_desc(): void
    {
        $query = QueryBuilder::new()->sort('company', 'desc')->build();

        self::assertStringContainsString('sort=-company', $query);
    }

    public function test_builds_multiple_sorts(): void
    {
        $query = QueryBuilder::new()
            ->sort('company')
            ->sort('customerNumber', 'desc')
            ->build();

        self::assertStringContainsString('sort=company%2C-customerNumber', $query);
    }

    public function test_sets_page_and_page_size(): void
    {
        $query = QueryBuilder::new()
            ->page(3)
            ->pageSize(100)
            ->build();

        self::assertStringContainsString('page=3', $query);
        self::assertStringContainsString('pageSize=100', $query);
    }

    public function test_page_minimum_is_one(): void
    {
        $q = QueryBuilder::new()->page(0);

        self::assertSame(1, $q->getPage());
    }

    public function test_page_size_is_capped_at_1000(): void
    {
        $q = QueryBuilder::new()->pageSize(9999);

        self::assertSame(1000, $q->getPageSize());
    }

    public function test_builds_in_filter(): void
    {
        $query = QueryBuilder::new()
            ->filterIn('status', ['OPEN', 'CONFIRMED'])
            ->build();

        // A comma-separated list is answered with HTTP 400 by the live API, a JSON array is accepted.
        self::assertStringContainsString('status-in=["OPEN","CONFIRMED"]&', urldecode($query));
    }

    public function test_build_for_count_excludes_pagination(): void
    {
        $queryString = QueryBuilder::new()
            ->filterEq('active', true)
            ->buildForCount();

        self::assertStringContainsString('active-eq=true', $queryString);
        self::assertStringNotContainsString('page', $queryString);
        self::assertStringNotContainsString('pageSize', $queryString);
    }

    public function test_build_for_count_returns_empty_string_with_no_filters(): void
    {
        $queryString = QueryBuilder::new()->buildForCount();

        self::assertSame('', $queryString);
    }

    public function test_builds_is_null_filter(): void
    {
        $query = QueryBuilder::new()
            ->filter('deletedDate', \miralsoft\weclapp\api\Query\FilterOperator::IS_NULL)
            ->build();

        self::assertStringContainsString('deletedDate-null=true', $query);
    }

    public function test_builds_not_null_filter(): void
    {
        $query = QueryBuilder::new()
            ->filter('externalId', \miralsoft\weclapp\api\Query\FilterOperator::NOT_NULL)
            ->build();

        self::assertStringContainsString('externalId-notnull=true', $query);
    }

    public function test_builds_not_in_filter(): void
    {
        $query = QueryBuilder::new()
            ->filter('status', \miralsoft\weclapp\api\Query\FilterOperator::NOT_IN, ['CANCELLED', 'VOID'])
            ->build();

        self::assertStringContainsString('status-notin=["CANCELLED","VOID"]&', urldecode($query));
    }

    /**
     * weclapp drops a filter whose operator it does not recognise instead of rejecting the
     * request, so a misspelled suffix does not fail: it silently returns unfiltered results.
     * Three of the twelve operators were misspelled until 2.1.0 and nothing noticed for as long
     * as the library existed. These are the suffixes the live API was measured to honour on
     * 2026-12-18, each against a tenant with a known distribution, so a wrong one cannot come
     * back unseen.
     *
     * @return array<string, array{\miralsoft\weclapp\api\Query\FilterOperator, string}>
     */
    public static function operatorSuffixes(): array
    {
        $op = '\miralsoft\weclapp\api\Query\FilterOperator';

        return [
            'eq'       => [constant("$op::EQ"), '-eq'],
            'ne'       => [constant("$op::NEQ"), '-ne'],
            'gt'       => [constant("$op::GT"), '-gt'],
            'ge'       => [constant("$op::GTE"), '-ge'],
            'lt'       => [constant("$op::LT"), '-lt'],
            'le'       => [constant("$op::LTE"), '-le'],
            'like'     => [constant("$op::LIKE"), '-like'],
            'ilike'    => [constant("$op::ILIKE"), '-ilike'],
            'in'       => [constant("$op::IN"), '-in'],
            'not in'   => [constant("$op::NOT_IN"), '-notin'],
            'is null'  => [constant("$op::IS_NULL"), '-null'],
            'not null' => [constant("$op::NOT_NULL"), '-notnull'],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('operatorSuffixes')]
    public function test_operator_matches_the_suffix_the_api_honours(
        \miralsoft\weclapp\api\Query\FilterOperator $operator,
        string $expected,
    ): void {
        self::assertSame($expected, $operator->value);
    }

    public function test_fluent_interface_returns_same_instance(): void
    {
        $builder = QueryBuilder::new();
        $result  = $builder->filterEq('active', true);

        self::assertSame($builder, $result);
    }

    public function test_a_list_takes_enums_booleans_and_numbers_and_may_be_empty(): void
    {
        $query = QueryBuilder::new()
            ->filterIn('a', [\miralsoft\weclapp\api\Enum\CustomAttributeType::String, true, 7])
            ->filterIn('b', [])
            ->buildForCount();

        self::assertSame('?a-in=["STRING","true","7"]&b-in=[]', urldecode($query));
    }

    /**
     * Sent without its value, the condition would be lost and the query would return everything.
     */
    public function test_a_null_value_is_refused(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('customerId');

        QueryBuilder::new()->filterEq('customerId', null);
    }

    public function test_a_null_inside_a_list_is_refused(): void
    {
        $this->expectException(\InvalidArgumentException::class);

        QueryBuilder::new()->filterIn('customerId', ['1', null]);
    }

    /**
     * The live API applies both conditions when a parameter is sent twice.
     */
    public function test_a_repeated_condition_is_sent_as_well(): void
    {
        self::assertSame(
            '?status-ne=NEW&status-ne=VOID',
            QueryBuilder::new()->filterNeq('status', 'NEW')->filterNeq('status', 'VOID')->buildForCount(),
        );
    }

    public function test_a_second_eq_on_a_field_replaces_the_first(): void
    {
        self::assertSame(
            '?status-eq=VOID',
            QueryBuilder::new()->filterEq('status', 'NEW')->filterEq('status', 'VOID')->buildForCount(),
        );
    }
}
