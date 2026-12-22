<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Tests\Unit\DTO;

use DateTimeImmutable;
use miralsoft\weclapp\api\Client\WeclappClient;
use miralsoft\weclapp\api\DTO\RecurringInvoiceDTO;
use miralsoft\weclapp\api\Resource\AbstractResource;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;
use ReflectionNamedType;

/**
 * Compares the DTO of every resource with the specification, so that a field weclapp adds is
 * noticed when openapi_v2.json is refreshed instead of being dropped without a word.
 */
final class SpecificationCoverageTest extends TestCase
{
    /** @var array<string, mixed>|null */
    private static ?array $schemas = null;

    /**
     * @return array<string, array<string, mixed>> Properties of a schema, inherited ones included.
     */
    private static function properties(string $schema): array
    {
        if (self::$schemas === null) {
            $spec          = json_decode((string) file_get_contents(__DIR__ . '/../../../openapi_v2.json'), true);
            self::$schemas = $spec['components']['schemas'];
        }

        $collect = static function (array $node) use (&$collect): array {
            $properties = isset($node['$ref']) ? $collect(self::$schemas[basename($node['$ref'])]) : [];
            foreach ($node['allOf'] ?? [] as $part) {
                $properties = array_merge($properties, $collect($part));
            }

            return array_merge($properties, $node['properties'] ?? []);
        };

        return $collect(self::$schemas[$schema] ?? []);
    }

    /**
     * @return array<string, array{string, class-string}> Accessor => endpoint and DTO class.
     */
    public static function resources(): array
    {
        $resources = [];
        foreach ((new ReflectionClass(WeclappClient::class))->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
            $type = $method->getReturnType();
            if (!$type instanceof ReflectionNamedType || !is_subclass_of($type->getName(), AbstractResource::class)) {
                continue;
            }
            $defaults = (new ReflectionClass($type->getName()))->getDefaultProperties();
            if (self::properties($defaults['endpoint']) !== []) {
                $resources[$method->getName()] = [$defaults['endpoint'], $defaults['dtoClass']];
            }
        }

        return $resources;
    }

    public function test_the_comparison_covers_the_resources_the_specification_describes(): void
    {
        self::assertGreaterThan(80, count(self::resources()));
    }

    /**
     * An invented, non-empty value of the type the specification gives a field.
     *
     * @param array<string, mixed> $node
     */
    private static function example(array $node, int $depth = 0): mixed
    {
        if (isset($node['allOf']) && count($node['allOf']) === 1) {
            $node = $node['allOf'][0];
        }
        if (isset($node['$ref'])) {
            $name   = basename($node['$ref']);
            $fields = self::properties($name);
            if (isset(self::$schemas[$name]['enum'])) {
                return self::$schemas[$name]['enum'][0];
            }

            // Schemas may refer to each other in a circle.
            return $depth > 2 ? ['id' => '1'] : array_map(
                static fn (array $field): mixed => self::example($field, $depth + 1),
                $fields,
            );
        }

        return match ($node['type'] ?? null) {
            'array'   => [self::example($node['items'], $depth + 1)],
            'boolean' => true,
            'integer' => 1700000000000,
            'object'  => ['key' => 'invented'],
            default   => ($node['format'] ?? '') === 'decimal' ? '12.50' : 'invented',
        };
    }

    /**
     * Mapped means read as well: a value sent for a field has to make a difference to the DTO.
     *
     * @param class-string $dtoClass
     */
    #[DataProvider('resources')]
    public function test_every_field_of_the_specification_is_mapped(string $endpoint, string $dtoClass): void
    {
        $empty   = $dtoClass::fromArray([]);
        $missing = [];
        foreach (self::properties($endpoint) as $field => $node) {
            // Some flags read as true when absent, so false is tried as well.
            $examples = ($node['type'] ?? null) === 'boolean' ? [true, false] : [self::example($node)];
            $read     = array_filter(
                property_exists($dtoClass, $field) ? $examples : [],
                static fn (mixed $value): bool =>
                    $dtoClass::fromArray([$field => $value])->{$field} != $empty->{$field},
            );
            if ($read === []) {
                $missing[] = $field;
            }
        }

        self::assertSame([], $missing, "$dtoClass lacks fields the specification lists");
    }

    /**
     * Every getter that returns a date has to read the field it is named after.
     */
    public function test_every_date_accessor_reads_its_own_field(): void
    {
        $checked = 0;
        foreach (glob(__DIR__ . '/../../../src/DTO/*.php') ?: [] as $file) {
            $class = new ReflectionClass('miralsoft\weclapp\api\DTO\\' . basename($file, '.php'));
            foreach ($class->isAbstract() ? [] : $class->getMethods(ReflectionMethod::IS_PUBLIC) as $method) {
                $field = lcfirst(substr($method->getName(), 3));
                $type  = $method->getReturnType();
                if (
                    !$type instanceof ReflectionNamedType || $type->getName() !== DateTimeImmutable::class
                    || !str_starts_with($method->getName(), 'get') || !$class->hasProperty($field)
                ) {
                    continue;
                }

                $label = $class->getShortName() . '::' . $method->getName() . '()';
                $full  = $class->getMethod('fromArray')->invoke(null, [$field => 1700000000000]);
                $empty = $class->getMethod('fromArray')->invoke(null, []);

                self::assertSame('2023-11-14', $method->invoke($full)?->format('Y-m-d'), $label);
                self::assertNull($method->invoke($empty), "$label without the field");
                $checked++;
            }
        }

        self::assertGreaterThan(90, $checked);
    }

    /**
     * The specification has no schema for this entity. The fields are those live records carried.
     */
    public function test_a_recurring_invoice_carries_the_fields_live_records_have(): void
    {
        $strings = [
            'creatorId', 'currencyConversionRate', 'dispatchCountryCode', 'grossAmountInCompanyCurrency',
            'grossAmountWithoutShippingCosts', 'grossAmountWithoutShippingCostsInCompanyCurrency',
            'headerDiscount', 'headerSurcharge', 'netAmountInCompanyCurrency', 'netAmountWithoutShippingCosts',
            'netAmountWithoutShippingCostsInCompanyCurrency', 'nonStandardTaxId', 'paymentMethodId',
            'recordCurrencyId', 'recordFreeText', 'salesChannel', 'termOfPaymentId', 'vatAmount',
            'vatAmountInCompanyCurrency',
        ];
        $data = array_combine($strings, array_map(static fn (string $s): string => "value of $s", $strings)) + [
            'currencyConversionDate' => 1700000000000, 'pricingDate' => 1700000000000,
            'currencyConversionLocked' => true, 'disableRecordEmailingRule' => true, 'factoring' => true,
            'tags' => ['example'],
        ];

        $dto = RecurringInvoiceDTO::fromArray($data + [
            'deliveryAddress' => ['city' => 'Musterstadt'], 'recordAddress' => ['city' => 'Musterdorf'],
            'recordEmailAddresses' => ['toAddresses' => 'info@example.com'],
            'commissionSalesPartners' => [['id' => '1']], 'shippingCostItems' => [['id' => '2']],
        ]);

        foreach ($data as $field => $value) {
            self::assertSame($value, $dto->{$field}, $field);
        }
        self::assertSame('Musterstadt', $dto->deliveryAddress?->city);
        self::assertSame('Musterdorf', $dto->recordAddress?->city);
        self::assertNotNull($dto->recordEmailAddresses);
        self::assertCount(1, $dto->commissionSalesPartners);
        self::assertCount(1, $dto->shippingCostItems);
    }
}
