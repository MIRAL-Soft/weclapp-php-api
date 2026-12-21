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
use miralsoft\weclapp\api\DTO\CustomAttributeDTO;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/**
 * The eight reference entities added in 2.2.0 that carry fields of their own, as opposed to the
 * seven uniform lookup tables covered by LookupResourcesTest.
 *
 * The payloads below are shaped after records read from a live tenant, including the values that
 * came back empty there: paymentMethod sends no `type` on every record in that tenant, and
 * commercialLanguage sends no `countryCode`, so both are exercised as null here.
 */
class ReferenceResourcesTest extends TestCase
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
            'tax'                => ['taxes', 'tax', $dto . 'TaxDTO'],
            'currency'           => ['currencies', 'currency', $dto . 'CurrencyDTO'],
            'commercialLanguage' => ['commercialLanguages', 'commercialLanguage', $dto . 'CommercialLanguageDTO'],
            'paymentMethod'      => ['paymentMethods', 'paymentMethod', $dto . 'PaymentMethodDTO'],
            'region'             => ['regions', 'region', $dto . 'RegionDTO'],
            'termOfPayment'      => ['termsOfPayment', 'termOfPayment', $dto . 'TermOfPaymentDTO'],
            'shippingCarrier'    => ['shippingCarriers', 'shippingCarrier', $dto . 'ShippingCarrierDTO'],
            'user'               => ['users', 'user', $dto . 'UserDTO'],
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
     * @param array<string, mixed> $payload
     */
    private function clientFor(array $payload, array &$history): WeclappClient
    {
        return $this->makeClient([new Response(200, [], (string) json_encode($payload))], $history);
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

    public function test_tax_maps_its_rate_and_its_accounts(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '14', 'version' => '2', 'createdDate' => 1576627200000, 'lastModifiedDate' => 1576627200000,
            'name' => 'Steuerfrei (VK)', 'taxValue' => '0', 'taxType' => 'VALUE_ADDED_TAX', 'taxKey' => 'DE_ADD_ZERO',
            'accountId' => '100', 'contraAccountId' => '200', 'defaultNominalAccountId' => '300',
        ], $history);

        $tax = $client->taxes()->find('14');

        self::assertSame('Steuerfrei (VK)', $tax->name);
        self::assertSame('0', $tax->taxValue);
        self::assertSame('VALUE_ADDED_TAX', $tax->taxType);
        self::assertSame('DE_ADD_ZERO', $tax->taxKey);
        self::assertSame('100', $tax->accountId);
        self::assertSame('200', $tax->contraAccountId);
        self::assertSame('300', $tax->defaultNominalAccountId);
        self::assertNull($tax->depositAccountId);
    }

    public function test_payment_method_reads_an_absent_type_as_null(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '3', 'name' => 'Abschlagzahlung 50%', 'discountPercentage' => '50',
            'autoClearingAccountTransaction' => false,
        ], $history);

        $method = $client->paymentMethods()->find('3');

        self::assertSame('Abschlagzahlung 50%', $method->name);
        self::assertSame('50', $method->discountPercentage);
        self::assertNull($method->type, 'the reference tenant sends no type on any record');
        self::assertFalse($method->autoClearingAccountTransaction);
    }

    public function test_term_of_payment_maps_its_due_date_rule_and_conditions(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '1', 'name' => 'Sofort', 'active' => true, 'dueDateOption' => 'IMMEDIATE',
            'conditions' => [['numberOfDays' => 14, 'discountPercentage' => '2']],
        ], $history);

        $term = $client->termsOfPayment()->find('1');

        self::assertSame('Sofort', $term->name);
        self::assertTrue($term->active);
        self::assertSame('IMMEDIATE', $term->dueDateOption);
        self::assertCount(1, $term->conditions);
        self::assertNull($term->numberOfDays, 'not populated in the reference tenant');
    }

    public function test_shipping_carrier_maps_its_parcel_defaults_and_service_flags(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '7', 'name' => 'DHL Standard', 'active' => true, 'positionNumber' => 1,
            'shippingServiceProviderType' => 'SHIPCLOUD', 'internalShippingCarrier' => 'DHL_STANDARD',
            'length' => 30, 'width' => 20, 'height' => 10, 'saturdayDelivery' => true,
            'dhlGoGreenPlusService' => false,
        ], $history);

        $carrier = $client->shippingCarriers()->find('7');

        self::assertSame('DHL Standard', $carrier->name);
        self::assertSame('SHIPCLOUD', $carrier->shippingServiceProviderType);
        self::assertSame('DHL_STANDARD', $carrier->internalShippingCarrier);
        self::assertSame([30, 20, 10], [$carrier->length, $carrier->width, $carrier->height]);
        self::assertTrue($carrier->saturdayDelivery);
        self::assertFalse($carrier->dhlGoGreenPlusService);
        self::assertNull($carrier->sendcloudContractId);
    }

    public function test_user_hydrates_its_custom_attributes(): void
    {
        $history = [];
        $client  = $this->clientFor([
            'id' => '700006', 'username' => 'm.mustermann', 'firstName' => 'Max', 'lastName' => 'Mustermann',
            'status' => 'ACTIVE', 'superUser' => true, 'userRoles' => [['id' => '1']],
            'customAttributes' => [['attributeDefinitionId' => 'def-1', 'stringValue' => 'x']],
        ], $history);

        $user = $client->users()->find('700006');

        self::assertSame('m.mustermann', $user->username);
        self::assertSame('Max Mustermann', $user->getFullName());
        self::assertSame('ACTIVE', $user->status);
        self::assertTrue($user->superUser);
        self::assertCount(1, $user->userRoles);
        self::assertInstanceOf(CustomAttributeDTO::class, $user->customAttributes[0]);
    }

    /**
     * The reference tenant has a service account with no first or last name, so the fallback is
     * the normal case rather than an edge case.
     */
    public function test_user_full_name_falls_back_to_the_login_name(): void
    {
        $history = [];
        $client  = $this->clientFor(['id' => '1', 'username' => 'weclapp'], $history);

        self::assertSame('weclapp', $client->users()->find('1')->getFullName());
    }

    public function test_commercial_language_reads_an_absent_country_code_as_null(): void
    {
        $history = [];
        $client  = $this->clientFor(['id' => '1', 'languageCode' => 'de'], $history);

        $language = $client->commercialLanguages()->find('1');

        self::assertSame('de', $language->languageCode);
        self::assertNull($language->countryCode, 'not populated in the reference tenant');
    }

    public function test_region_maps_its_country_and_match_code(): void
    {
        $history = [];
        $client  = $this->clientFor(
            ['id' => '5', 'name' => 'Dresden', 'countryCode' => 'DE', 'matchCode' => '01'],
            $history,
        );

        $region = $client->regions()->find('5');

        self::assertSame('Dresden', $region->name);
        self::assertSame('DE', $region->countryCode);
        self::assertSame('01', $region->matchCode);
        self::assertNull($region->responsibleUserId);
    }
}
