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
use miralsoft\weclapp\api\DTO\ArticlePriceDTO;
use miralsoft\weclapp\api\DTO\CustomAttributeDTO;
use miralsoft\weclapp\api\DTO\TranslationValueDTO;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * The catalogue, tax and fulfilment entities added in 2.2.0.
 *
 * The payloads are shaped after records read from a live tenant, with names and numbers replaced
 * by neutral ones. Fields that came back absent there are exercised as null, so that what the
 * tenant does not populate is written down rather than assumed.
 */
class CatalogueResourcesTest extends TestCase
{
    /**
     * Accessor on WeclappClient, endpoint, DTO class.
     *
     * @return array<string, array{string, string, class-string}>
     */
    public static function resources(): array
    {
        $dto = 'miralsoft\weclapp\api\DTO\\';

        return [
            'articlePrice'         => ['articlePrices', 'articlePrice', $dto . 'ArticlePriceDTO'],
            'articleSupplySource'  => [
                'articleSupplySources',
                'articleSupplySource',
                $dto . 'ArticleSupplySourceDTO',
            ],
            'translation'          => ['translations', 'translation', $dto . 'TranslationDTO'],
            'taxDeterminationRule' => [
                'taxDeterminationRules',
                'taxDeterminationRule',
                $dto . 'TaxDeterminationRuleDTO',
            ],
            'fulfillmentProvider'  => [
                'fulfillmentProviders',
                'fulfillmentProvider',
                $dto . 'FulfillmentProviderDTO',
            ],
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

    /**
     * @param array<int, array<string, mixed>> $history
     */
    private function query(array $history, int $i = 0): string
    {
        return urldecode((string) $history[$i]['request']->getUri()->getQuery());
    }

    #[DataProvider('resources')]
    public function test_each_resource_reads_its_own_endpoint_and_returns_its_own_dto(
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

    public function test_a_standalone_price_names_the_article_it_belongs_to(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700029', 'version' => '9', 'articleId' => '700028', 'currencyId' => '801',
            'createdDate' => 1700345600000, 'lastModifiedDate' => 1701036800000,
            'lastModifiedByUserId' => '700005', 'price' => '10', 'priceScaleType' => 'SCALE_FROM',
            'priceScaleValue' => '0', 'salesChannel' => 'NET1', 'endDate' => 1609455599000,
            'reductionAdditions' => [],
        ], $history);

        $price = $client->articlePrices()->find('700029');

        self::assertSame('700028', $price->articleId);
        self::assertSame('10', $price->price);
        self::assertSame(10.0, $price->getPrice());
        self::assertSame('NET1', $price->salesChannel);
        self::assertSame('SCALE_FROM', $price->priceScaleType);
        self::assertNull($price->customerId, 'this price is not tied to one customer');
        self::assertNull($price->startDate);
        self::assertSame('2020-12-31', $price->getEndDate()?->format('Y-m-d'));
    }

    public function test_a_price_read_inside_an_article_names_no_article(): void
    {
        $price = ArticlePriceDTO::fromArray([
            'id' => '700058', 'version' => '0', 'currencyId' => '801', 'price' => '4.5',
            'createdDate' => 1702160000000, 'lastModifiedDate' => 1702073600000,
            'priceScaleType' => 'SCALE_FROM', 'priceScaleValue' => '0', 'reductionAdditions' => [],
        ]);

        self::assertNull(
            $price->articleId,
            'only the standalone /articlePrice form carries the article reference',
        );
        self::assertNull($price->salesChannel, 'a purchase price has no sales channel either');
        self::assertSame('4.5', $price->price);
    }

    public function test_prices_of_one_article_are_filtered_on_the_article(): void
    {
        $history = [];
        $client  = $this->clientForList([
            ['id' => '700029', 'articleId' => '700028', 'price' => '10'],
            ['id' => '700030', 'articleId' => '700028', 'price' => '9'],
        ], $history);

        $prices = $client->articlePrices()->findByArticleId('700028');

        self::assertCount(2, $prices);
        self::assertSame('9', $prices[1]->price);
        self::assertStringContainsString('articleId-eq=700028', $this->query($history));
    }

    public function test_a_supply_source_hydrates_the_supplier_prices_and_custom_attributes(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700032', 'version' => '5', 'articleNumber' => '700001', 'name' => 'Example part',
            'createdDate' => 1700345600000, 'lastModifiedDate' => 1702073600000,
            'supplierId' => '700031', 'unitId' => '700008', 'taxRateType' => 'STANDARD',
            'dropshippingPossible' => false, 'ignoreInDropshippingAutomation' => false,
            'procurementLeadDays' => 3,
            'articlePrices' => [[
                'id' => '700058', 'version' => '0', 'currencyId' => '801', 'price' => '4.5',
                'createdDate' => 1702160000000, 'lastModifiedDate' => 1702073600000,
                'priceScaleType' => 'SCALE_FROM', 'priceScaleValue' => '0',
                'startDate' => 1701987200000, 'reductionAdditions' => [],
            ]],
            'customAttributes' => [[
                'id' => '700046', 'version' => '0', 'attributeDefinitionId' => '700045',
                'stringValue' => 'Example value',
            ]],
        ], $history);

        $source = $client->articleSupplySources()->find('700032');

        self::assertSame('700001', $source->articleNumber);
        self::assertSame('700031', $source->supplierId);
        self::assertSame(3, $source->procurementLeadDays);
        self::assertFalse($source->dropshippingPossible);

        self::assertCount(1, $source->articlePrices);
        self::assertInstanceOf(ArticlePriceDTO::class, $source->articlePrices[0]);
        self::assertSame('4.5', $source->articlePrices[0]->price);
        self::assertNull(
            $source->articlePrices[0]->salesChannel,
            'weclapp sends no sales channel on a purchase price',
        );
        self::assertNull($source->articlePrices[0]->articleId);

        self::assertCount(1, $source->customAttributes);
        self::assertInstanceOf(CustomAttributeDTO::class, $source->customAttributes[0]);

        self::assertNull($source->ean, 'the reference tenant leaves the supplier EAN empty');
        self::assertNull($source->supplierStockQuantity);
    }

    public function test_supply_sources_are_filtered_by_supplier_and_by_article_number(): void
    {
        $history = [];
        $client  = $this->makeClient([
            new Response(200, [], (string) json_encode(['result' => []])),
            new Response(200, [], (string) json_encode(['result' => [['id' => '700032'], ['id' => '700033']]])),
        ], $history);

        $client->articleSupplySources()->findBySupplierId('700031');
        $found = $client->articleSupplySources()->findByArticleNumber('700001');

        self::assertStringContainsString('supplierId-eq=700031', $this->query($history, 0));
        self::assertStringContainsString('articleNumber-eq=700001', $this->query($history, 1));
        self::assertSame(
            ['700032', '700033'],
            array_column($found, 'id'),
            'several suppliers may use the same number, and none of them may go missing',
        );
    }

    public function test_an_unknown_supplier_article_number_returns_an_empty_list(): void
    {
        $history = [];
        $client  = $this->clientForList([], $history);

        self::assertSame([], $client->articleSupplySources()->findByArticleNumber('zzz'));
    }

    public function test_a_translation_hydrates_one_entry_per_locale(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '811', 'version' => '0', 'key' => 'ex store',
            'createdDate' => 1700172800000, 'lastModifiedDate' => 1700086400000,
            'values' => [
                [
                    'id' => '812', 'version' => '0', 'locale' => 'de', 'text' => 'Lieferdatum',
                    'createdDate' => 1700172800000, 'lastModifiedDate' => 1700172800000,
                ],
                [
                    'id' => '813', 'version' => '0', 'locale' => 'en', 'text' => 'Delivery date',
                    'createdDate' => 1700172800000, 'lastModifiedDate' => 1700172800000,
                ],
            ],
        ], $history);

        $translation = $client->translations()->find('811');

        self::assertSame('ex store', $translation->key);
        self::assertCount(2, $translation->values);
        self::assertInstanceOf(TranslationValueDTO::class, $translation->values[0]);
        self::assertSame('de', $translation->values[0]->locale);
        self::assertSame('Lieferdatum', $translation->values[0]->text);
        self::assertSame('en', $translation->values[1]->locale);
    }

    public function test_a_translation_is_looked_up_by_its_key(): void
    {
        $history = [];
        $client  = $this->clientForList([['id' => '811', 'key' => 'ex store']], $history);

        $translation = $client->translations()->findByKey('ex store');

        self::assertNotNull($translation);
        self::assertSame('811', $translation->id);
        self::assertStringContainsString('key-eq=ex store', $this->query($history));
    }

    public function test_a_tax_rule_maps_the_route_it_applies_to(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700055', 'version' => '1', 'taxId' => '700007', 'sales' => true,
            'createdDate' => 1701728000000, 'lastModifiedDate' => 1701814400000,
            'dispatchCountryCode' => 'DE', 'recipientCountryCode' => 'DE', 'validVatId' => false,
            'endDate' => 1700950400000,
        ], $history);

        $rule = $client->taxDeterminationRules()->find('700055');

        self::assertSame('700007', $rule->taxId);
        self::assertTrue($rule->sales);
        self::assertFalse($rule->validVatId);
        self::assertSame('DE', $rule->dispatchCountryCode);
        self::assertSame('DE', $rule->recipientCountryCode);
        self::assertNull($rule->partyType, 'this rule is not limited to one kind of party');
        self::assertNull($rule->taxRateType);
        self::assertNull($rule->startDate);
        self::assertSame(1700950400000, $rule->endDate, 'dates on this entity stay epoch milliseconds');
    }

    public function test_the_two_sides_of_the_business_are_read_apart(): void
    {
        $history = [];
        $client  = $this->makeClient([
            new Response(200, [], (string) json_encode(['result' => []])),
            new Response(200, [], (string) json_encode(['result' => []])),
        ], $history);

        $client->taxDeterminationRules()->findForSales();
        $client->taxDeterminationRules()->findForPurchasing();

        self::assertStringContainsString('sales-eq=true', $this->query($history, 0));
        self::assertStringContainsString('sales-eq=false', $this->query($history, 1));
    }

    public function test_a_fulfillment_provider_maps_its_kind(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700004', 'version' => '1', 'name' => 'weclapp internal provider',
            'createdDate' => 1700259200000, 'lastModifiedDate' => 1576627200000,
            'fulfillmentProviderType' => 'INTERNAL',
        ], $history);

        $provider = $client->fulfillmentProviders()->find('700004');

        self::assertSame('weclapp internal provider', $provider->name);
        self::assertSame('INTERNAL', $provider->fulfillmentProviderType);
        self::assertNull(
            $provider->warehouseId,
            'the reference tenant names no warehouse on its internal provider',
        );
    }
}
