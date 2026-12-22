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
use miralsoft\weclapp\api\DTO\AbstractDTO;
use miralsoft\weclapp\api\DTO\PurchaseInvoiceDTO;
use miralsoft\weclapp\api\DTO\PurchaseInvoiceItemDTO;
use miralsoft\weclapp\api\DTO\RecordAddressDTO;
use miralsoft\weclapp\api\DTO\SalesChannelDTO;
use miralsoft\weclapp\api\DTO\StatusChangeDTO;
use miralsoft\weclapp\api\Query\QueryBuilder;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * The entities of 2.2.0 that were mapped from the specification.
 *
 * What rests on evidence here and what does not:
 *
 * - No record of these entities was found in the reference tenant, so no payload in this file was
 *   read from a live record. The payloads are built from `openapi_v2.json`, the specification the live API
 *   serves. These tests therefore show that the DTOs agree with the specification, not that the
 *   specification agrees with what weclapp sends.
 * - `archivedEmail` and `salesChannel` are the exceptions: records of both were read live and carry
 *   the fields the specification names.
 * - The filter names were checked live. The API answers HTTP 400 for a field it does not know, even
 *   on an empty table, and 200 for each of the ones below. That a filter selects the right records
 *   could not be observed, because there are none.
 */
class SpecificationOnlyResourcesTest extends TestCase
{
    /** @var array<string, mixed>|null */
    private static ?array $schemas = null;

    /**
     * Endpoint, which is also the schema name, to accessor on WeclappClient.
     */
    private const ACCESSORS = [
        'absenceType' => 'absenceTypes',
        'approval' => 'approvals',
        'approvalGroup' => 'approvalGroups',
        'approvalRule' => 'approvalRules',
        'archivedEmail' => 'archivedEmails',
        'articleItemGroup' => 'articleItemGroups',
        'attendance' => 'attendances',
        'blanketSalesOrder' => 'blanketSalesOrders',
        'calendar' => 'calendars',
        'calendarEvent' => 'calendarEvents',
        'campaign' => 'campaigns',
        'campaignParticipant' => 'campaignParticipants',
        'comment' => 'comments',
        'costCenter' => 'costCenters',
        'costType' => 'costTypes',
        'crmEvent' => 'crmEvents',
        'externalConnection' => 'externalConnections',
        'manufacturer' => 'manufacturers',
        'opportunity' => 'opportunities',
        'paymentRun' => 'paymentRuns',
        'paymentRunItem' => 'paymentRunItems',
        'performanceRecord' => 'performanceRecords',
        'priceCalculationParameter' => 'priceCalculationParameters',
        'projectOrderStatusPage' => 'projectOrderStatusPages',
        'purchaseInvoice' => 'purchaseInvoices',
        'purchaseOpenItem' => 'purchaseOpenItems',
        'rebate' => 'rebates',
        'recordEmailingRule' => 'recordEmailingRules',
        'remotePrintJob' => 'remotePrintJobs',
        'salesTeam' => 'salesTeams',
        'sepaDirectDebitMandate' => 'sepaDirectDebitMandates',
        'serviceQuota' => 'serviceQuotas',
        'shipmentMethod' => 'shipmentMethods',
        'tag' => 'tags',
        'task' => 'tasks',
        'taskList' => 'taskLists',
        'taskTemplate' => 'taskTemplates',
        'timeRecord' => 'timeRecords',
        'workingTimeRule' => 'workingTimeRules',
    ];

    /**
     * Accessor, method, the filter it has to send, whether it returns a list. A filter ending in 9 is
     * called with "9" as its argument, the others take none.
     */
    private const LOOKUPS = [
        ['absenceTypes', 'findActive', 'active-eq=true', true],
        ['approvals', 'findByEntityId', 'entityId-eq=9', true],
        ['approvals', 'findOpen', 'currentStatusType-eq=OPEN', true],
        ['approvalRules', 'findActive', 'active-eq=true', true],
        ['attendances', 'findByEmployeeId', 'employeeId-eq=9', true],
        ['blanketSalesOrders', 'findByCustomerId', 'customerId-eq=9', true],
        ['blanketSalesOrders', 'findByNumber', 'blanketSalesOrderNumber-eq=9', false],
        ['calendars', 'findByOwnerId', 'ownerId-eq=9', true],
        ['calendarEvents', 'findByCalendarId', 'calendarId-eq=9', true],
        ['campaignParticipants', 'findByCampaignId', 'campaignId-eq=9', true],
        ['costCenters', 'findByNumber', 'costCenterNumber-eq=9', false],
        ['costTypes', 'findByName', 'name-eq=9', false],
        ['crmEvents', 'findByPartyId', 'partyId-eq=9', true],
        ['crmEvents', 'findByOpportunityId', 'opportunityId-eq=9', true],
        ['manufacturers', 'findActive', 'active-eq=true', true],
        ['manufacturers', 'findByName', 'name-eq=9', false],
        ['opportunities', 'findByCustomerId', 'customerId-eq=9', true],
        ['opportunities', 'findBySalesStageId', 'salesStageId-eq=9', true],
        ['opportunities', 'findByNumber', 'opportunityNumber-eq=9', false],
        ['paymentRunItems', 'findByPaymentRunId', 'paymentRunId-eq=9', true],
        ['performanceRecords', 'findByCustomerId', 'customerId-eq=9', true],
        ['performanceRecords', 'findBySalesOrderId', 'salesOrderId-eq=9', true],
        ['priceCalculationParameters', 'findByArticleId', 'articleId-eq=9', true],
        ['projectOrderStatusPages', 'findByProjectOrderId', 'projectOrderId-eq=9', true],
        ['purchaseInvoices', 'findBySupplierId', 'supplierId-eq=9', true],
        ['purchaseInvoices', 'findByInvoiceNumber', 'invoiceNumber-eq=9', true],
        ['purchaseInvoices', 'findByInternalInvoiceNumber', 'internalInvoiceNumber-eq=9', false],
        ['purchaseOpenItems', 'findOpen', 'cleared-eq=false', true],
        ['purchaseOpenItems', 'findByPurchaseInvoiceId', 'purchaseInvoiceId-eq=9', true],
        ['rebates', 'findByCustomerId', 'customerId-eq=9', true],
        ['recordEmailingRules', 'findActive', 'active-eq=true', true],
        ['remotePrintJobs', 'findByStatus', 'printStatus-eq=9', true],
        ['sepaDirectDebitMandates', 'findByMandateReference', 'mandateReference-eq=9', false],
        ['serviceQuotas', 'findByCustomerId', 'customerId-eq=9', true],
        ['serviceQuotas', 'findOpen', 'status-eq=OPEN', true],
        ['shipmentMethods', 'findActive', 'active-eq=true', true],
        ['tags', 'findByName', 'name-eq=9', false],
        ['tasks', 'findByAssignee', 'assignees.userId-eq=9', true],
        ['tasks', 'findByCustomerId', 'customerId-eq=9', true],
        ['tasks', 'findByTicketId', 'ticketId-eq=9', true],
        ['tasks', 'findSubtasks', 'parentTaskId-eq=9', true],
        ['taskLists', 'findByResponsibleUserId', 'responsibleUserId-eq=9', true],
        ['timeRecords', 'findByUserId', 'userId-eq=9', true],
        ['timeRecords', 'findByTaskId', 'taskId-eq=9', true],
        ['timeRecords', 'findByTicketId', 'ticketId-eq=9', true],
        ['timeRecords', 'findBySalesOrderId', 'salesOrderId-eq=9', true],
    ];

    /**
     * @return array<string, array{string, string}>
     */
    public static function resources(): array
    {
        $cases = [];
        foreach (self::ACCESSORS as $endpoint => $accessor) {
            $cases[$endpoint] = [$endpoint, $accessor];
        }

        return $cases;
    }

    /**
     * Accessor, method, arguments, the filter the request has to carry, whether a list is returned.
     *
     * @return array<string, array{string, string, list<string>, string, bool}>
     */
    public static function lookups(): array
    {
        $cases = [];
        foreach (self::LOOKUPS as [$accessor, $method, $filter, $returnsList]) {
            $arguments                   = str_ends_with($filter, '=9') ? ['9'] : [];
            $cases["$accessor $method"] = [$accessor, $method, $arguments, $filter, $returnsList];
        }

        return $cases;
    }

    /**
     * @param list<array<string, mixed>> $payloads
     * @param array<int, array<string, mixed>> $history
     */
    private function clientFor(array $payloads, array &$history): WeclappClient
    {
        $stack = HandlerStack::create(new MockHandler(array_map(
            static fn(array $payload): Response => new Response(200, [], (string) json_encode($payload)),
            $payloads,
        )));
        $stack->push(Middleware::history($history));

        return new WeclappClient(
            new WeclappConfig(tenant: 'test', token: 'fake-value', maxRetries: 0),
            guzzle: new GuzzleClient(['handler' => $stack, 'http_errors' => false]),
        );
    }

    /**
     * @param array<int, array<string, mixed>> $history
     */
    private function query(array $history, int $i = 0): string
    {
        return urldecode((string) $history[$i]['request']->getUri()->getQuery());
    }

    /**
     * @return array<string, mixed>
     */
    private static function schema(string $name): array
    {
        if (self::$schemas === null) {
            $spec          = json_decode((string) file_get_contents(__DIR__ . '/../../../openapi_v2.json'), true);
            self::$schemas = $spec['components']['schemas'];
        }

        return self::$schemas[$name];
    }

    /**
     * All properties of a schema node, with inherited ones resolved.
     *
     * @param array<string, mixed> $node
     * @return array<string, array<string, mixed>>
     */
    private static function properties(array $node): array
    {
        $properties = isset($node['$ref']) ? self::properties(self::schema(basename($node['$ref']))) : [];
        foreach ($node['allOf'] ?? [] as $part) {
            $properties = array_merge($properties, self::properties($part));
        }

        return array_merge($properties, $node['properties'] ?? []);
    }

    /**
     * An invented value of the type the specification gives a field. Never the type's empty value,
     * so that a field the DTO fails to read cannot pass for one it did.
     *
     * @param array<string, mixed> $node
     */
    private static function example(array $node): mixed
    {
        if (isset($node['allOf']) && count($node['allOf']) === 1) {
            $node = $node['allOf'][0];
        }
        if (isset($node['$ref'])) {
            $target = self::schema(basename($node['$ref']));

            return $target['enum'][0] ?? array_map(self::example(...), self::properties($node));
        }

        return match ($node['type'] ?? null) {
            'array'   => [self::example($node['items'])],
            'boolean' => true,
            'integer' => 1700000000000,
            default   => ($node['format'] ?? '') === 'decimal' ? '12.50' : 'invented',
        };
    }

    /**
     * Compare a DTO with the payload it was read from, down through the nested DTOs.
     *
     * @param array<string, mixed> $payload
     */
    private function assertCarries(array $payload, AbstractDTO $dto, string $path): void
    {
        foreach ($payload as $field => $expected) {
            self::assertTrue(property_exists($dto, $field), "$path.$field is in the specification but not mapped");
            $actual = $dto->{$field};

            if ($actual instanceof AbstractDTO) {
                $this->assertCarries($expected, $actual, "$path.$field");
            } elseif (is_array($actual) && ($actual[0] ?? null) instanceof AbstractDTO) {
                self::assertCount(count($expected), $actual, "$path.$field");
                $this->assertCarries($expected[0], $actual[0], "$path.{$field}[0]");
            } else {
                self::assertSame($expected, $actual, "$path.$field");
            }
        }
    }

    #[DataProvider('resources')]
    public function test_a_record_with_every_specified_field_is_carried_completely(
        string $endpoint,
        string $accessor,
    ): void {
        $payload = self::example(['$ref' => '#/components/schemas/' . $endpoint]);
        $history = [];
        $dto     = $this->clientFor([$payload], $history)->{$accessor}()->find('1');

        self::assertStringEndsWith("/$endpoint/id/1", $history[0]['request']->getUri()->getPath());
        self::assertSame('miralsoft\weclapp\api\DTO\\' . ucfirst($endpoint) . 'DTO', $dto::class);
        $this->assertCarries($payload, $dto, $endpoint);
        self::assertNotNull($dto->getCreatedAt());
        self::assertNotNull($dto->getLastModifiedAt());
    }

    /**
     * weclapp leaves out fields that hold nothing, so a nearly empty record must not raise an error,
     * and nothing the specification calls optional may be made up.
     */
    #[DataProvider('resources')]
    public function test_a_record_with_nothing_but_an_id_reads_absent_fields_as_absent(
        string $endpoint,
        string $accessor,
    ): void {
        $history = [];
        $dto     = $this->clientFor([['id' => '7']], $history)->{$accessor}()->find('7');

        self::assertSame('7', $dto->id);
        foreach (self::properties(self::schema($endpoint)) as $field => $node) {
            $base = in_array($field, ['id', 'version', 'createdDate', 'lastModifiedDate'], true);
            if ($base || !empty($node['x-weclapp']['required'])) {
                continue;
            }
            self::assertContains($dto->{$field}, [null, []], "$endpoint.$field should read as absent");
        }
    }

    /**
     * @param list<string> $arguments
     */
    #[DataProvider('lookups')]
    public function test_a_lookup_asks_the_api_to_filter(
        string $accessor,
        string $method,
        array $arguments,
        string $filter,
        bool $returnsList,
    ): void {
        $history = [];
        $client  = $this->clientFor([['result' => [['id' => '5']]], ['result' => []]], $history);

        $found = $client->{$accessor}()->{$method}(...$arguments);
        $none  = $client->{$accessor}()->{$method}(...$arguments);

        self::assertContains($filter, explode('&', $this->query($history)));
        self::assertSame('5', $returnsList ? $found[0]->id : $found->id);
        self::assertSame($returnsList ? [] : null, $none);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function entityScopedResources(): array
    {
        return [
            'comment'       => ['comments', 'comment'],
            'archivedEmail' => ['archivedEmails', 'archivedEmail'],
        ];
    }

    #[DataProvider('entityScopedResources')]
    public function test_records_of_one_entity_are_read_across_pages(string $accessor, string $endpoint): void
    {
        $row     = static fn(int $i): array => ['id' => (string) $i];
        $history = [];
        $client  = $this->clientFor(
            [['result' => array_map($row, range(1, 100))], ['result' => [$row(101)]]],
            $history,
        );

        $records = $client->{$accessor}()->findByEntity('42', 'salesInvoice');

        self::assertCount(101, $records);
        self::assertSame('101', $records[100]->id);
        self::assertCount(2, $history);
        self::assertStringEndsWith("/$endpoint", $history[0]['request']->getUri()->getPath());
        foreach ([0, 1] as $i) {
            $parameters = explode('&', $this->query($history, $i));
            self::assertContains('entityId=42', $parameters);
            self::assertContains('entityName=salesInvoice', $parameters);
            self::assertContains('page=' . ($i + 1), $parameters);
        }
    }

    public function test_attachments_of_a_record_can_be_filtered_and_sorted(): void
    {
        foreach (['archivedEmails', 'comments', 'documents'] as $accessor) {
            $history = [];
            $client  = $this->clientFor([['result' => []]], $history);
            $extra   = QueryBuilder::new()->filterEq('id', '9')->sort('createdDate', 'desc')->page(7)->pageSize(3);

            $client->{$accessor}()->findByEntity('42', 'salesInvoice', $extra);

            $parameters = explode('&', $this->query($history, 0));
            self::assertContains('id-eq=9', $parameters, $accessor);
            self::assertContains('sort=-createdDate', $parameters, $accessor);
            self::assertContains('page=1', $parameters, "$accessor starts at the first page");
            self::assertContains('pageSize=100', $parameters, $accessor);
            self::assertSame(7, $extra->getPage(), 'the query passed in stays as it was');
        }
    }

    public function test_the_nested_objects_of_a_purchase_invoice_are_typed(): void
    {
        $payload = self::example(['$ref' => '#/components/schemas/purchaseInvoice']);
        $invoice = PurchaseInvoiceDTO::fromArray($payload);

        self::assertInstanceOf(PurchaseInvoiceItemDTO::class, $invoice->purchaseInvoiceItems[0]);
        self::assertInstanceOf(RecordAddressDTO::class, $invoice->recordAddress);
        self::assertInstanceOf(StatusChangeDTO::class, $invoice->statusHistory[0]);
        self::assertSame('12.50', $invoice->netAmount);
    }

    public function test_the_active_sales_channels_are_read_from_their_own_operation(): void
    {
        $rows    = ['result' => [['key' => 'NET1', 'name' => 'Shop'], ['key' => 'GROSS1']]];
        $history = [];
        $client  = $this->clientFor([$rows, $rows], $history);

        $channels = $client->salesChannels()->findActive();

        self::assertStringEndsWith('/salesChannel/activeSalesChannels', $history[0]['request']->getUri()->getPath());
        self::assertContainsOnlyInstancesOf(SalesChannelDTO::class, $channels);
        self::assertNull($channels[1]->name);
        self::assertSame(['NET1' => 'Shop', 'GROSS1' => 'GROSS1'], $client->salesChannels()->asMap());
    }
}
