<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Tests\Unit\DTO;

use miralsoft\weclapp\api\DTO\ContactDTO;
use miralsoft\weclapp\api\DTO\CustomerDTO;
use miralsoft\weclapp\api\DTO\PartyDTO;
use miralsoft\weclapp\api\DTO\SupplierDTO;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * PartyDTO, CustomerDTO, SupplierDTO and ContactDTO are four views of one payload: all four are
 * hydrated from the `party` endpoint, by PartyResource, CustomerResource, SupplierResource and
 * ContactResource respectively. They differ only in their convenience methods and in which half
 * of the fields is meaningful for the record at hand, never in which fields exist.
 *
 * Nothing enforced that until now, and the 2.1.0 specification refresh promptly broke it: the new
 * `customerActive` field was carried into PartyDTO alone, leaving the other three one field short,
 * so a customer read through CustomerResource could not see it. This test is the guard against a
 * repeat. When a field is added to one of the four, it is added to all four.
 */
class PartyDtoFamilyParityTest extends TestCase
{
    /**
     * @return list<class-string>
     */
    private function family(): array
    {
        return [PartyDTO::class, CustomerDTO::class, SupplierDTO::class, ContactDTO::class];
    }

    /**
     * @return list<string>
     */
    private function parameterNames(string $class): array
    {
        $constructor = (new ReflectionClass($class))->getConstructor();
        self::assertNotNull($constructor, "$class has no constructor");

        return array_map(static fn($p) => $p->getName(), $constructor->getParameters());
    }

    public function test_all_four_party_dtos_declare_the_same_fields(): void
    {
        $reference = $this->parameterNames(PartyDTO::class);

        foreach ($this->family() as $class) {
            $names = $this->parameterNames($class);

            self::assertSame(
                [],
                array_values(array_diff($reference, $names)),
                "$class is missing fields that PartyDTO has",
            );
            self::assertSame(
                [],
                array_values(array_diff($names, $reference)),
                "$class has fields that PartyDTO does not have",
            );
        }
    }

    public function test_all_four_party_dtos_hydrate_customer_active(): void
    {
        foreach ($this->family() as $class) {
            self::assertTrue(
                $class::fromArray(['customerActive' => true])->customerActive,
                "$class does not hydrate customerActive",
            );
            self::assertFalse(
                $class::fromArray([])->customerActive,
                "$class does not default customerActive to false",
            );
        }
    }

    /**
     * The guard above is only worth having if it can fail. A field present in PartyDTO but not in
     * its three siblings is exactly the 2.1.0 defect, so this reproduces that shape on a copy of
     * the data the guard works from and asserts that the comparison rejects it.
     */
    public function test_the_parity_comparison_rejects_a_field_present_in_only_one_dto(): void
    {
        $reference = $this->parameterNames(PartyDTO::class);
        $drifted   = array_values(array_diff($reference, ['customerActive']));

        self::assertSame(['customerActive'], array_values(array_diff($reference, $drifted)));
        self::assertNotSame($reference, $drifted);
    }
}
