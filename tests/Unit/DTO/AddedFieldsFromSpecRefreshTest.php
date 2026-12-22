<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Tests\Unit\DTO;

use miralsoft\weclapp\api\DTO\BankAccountDTO;
use miralsoft\weclapp\api\DTO\ContactDTO;
use miralsoft\weclapp\api\DTO\CostCenterWithDistributionPercentageDTO;
use miralsoft\weclapp\api\DTO\CustomerDTO;
use miralsoft\weclapp\api\DTO\CustomAttributeDTO;
use miralsoft\weclapp\api\DTO\ItemPickDTO;
use miralsoft\weclapp\api\DTO\PartyDTO;
use miralsoft\weclapp\api\DTO\QuotationDTO;
use miralsoft\weclapp\api\DTO\SalesInvoiceDTO;
use miralsoft\weclapp\api\DTO\SalesOrderDTO;
use miralsoft\weclapp\api\DTO\SalesOrderItemDTO;
use miralsoft\weclapp\api\DTO\SupplierDTO;
use PHPUnit\Framework\TestCase;
use ReflectionClass;

/**
 * Covers the fields the weclapp v2 schema gained between the specification shipped with 2.0.0
 * and the one refreshed on 2026-12-18, and the promise that adding them broke nothing.
 *
 * The field names and types come from the refreshed openapi_v2.json, not from guesswork.
 */
class AddedFieldsFromSpecRefreshTest extends TestCase
{
    /**
     * Every field added per DTO, with the default it has to fall back to when the API
     * does not send it.
     *
     * @return array<class-string, array<string, mixed>>
     */
    private function addedFields(): array
    {
        return [
            SalesOrderDTO::class => [
                'cost' => null,
                'costCenterId' => null,
                'vatAmount' => null,
                'vatAmountInCompanyCurrency' => null,
                'netAmountWithoutShippingCosts' => null,
                'netAmountWithoutShippingCostsInCompanyCurrency' => null,
                'grossAmountWithoutShippingCosts' => null,
                'grossAmountWithoutShippingCostsInCompanyCurrency' => null,
                'lastStatusChangeUserId' => null,
                'templateLabel' => null,
            ],
            SalesInvoiceDTO::class => [
                'cost' => null,
                'vatAmount' => null,
                'vatAmountInCompanyCurrency' => null,
                'netAmountWithoutShippingCosts' => null,
                'netAmountWithoutShippingCostsInCompanyCurrency' => null,
                'grossAmountWithoutShippingCosts' => null,
                'grossAmountWithoutShippingCostsInCompanyCurrency' => null,
                'lastStatusChangeUserId' => null,
                'recurringInvoiceId' => null,
            ],
            QuotationDTO::class => [
                'cost' => null,
                'vatAmount' => null,
                'vatAmountInCompanyCurrency' => null,
                'netAmountWithoutShippingCosts' => null,
                'netAmountWithoutShippingCostsInCompanyCurrency' => null,
                'grossAmountWithoutShippingCosts' => null,
                'grossAmountWithoutShippingCostsInCompanyCurrency' => null,
                'lastStatusChangeUserId' => null,
                'templateLabel' => null,
                'taskTemplateId' => null,
                'followupType' => null,
                'followupAutomaticInquire' => false,
                'followupCompleted' => false,
                'internalReminder' => false,
                'dateReminder' => null,
                'reminderCalculationType' => null,
                'reminderDateCalculationQuantity' => null,
                'reminderDateCalculationUnit' => null,
                'reminderSendType' => null,
                'ccMailReminder' => null,
                'ccUserReminder' => [],
            ],
            PartyDTO::class => ['customerActive' => false],
            CustomerDTO::class => ['customerActive' => false],
            SupplierDTO::class => ['customerActive' => false],
            ContactDTO::class => ['customerActive' => false],
            BankAccountDTO::class => ['paymentProviderConnectionId' => null],
            ItemPickDTO::class => ['customAttributes' => []],
            SalesOrderItemDTO::class => ['costCenterItems' => []],
        ];
    }

    public function test_every_added_field_falls_back_to_its_default_when_the_api_omits_it(): void
    {
        foreach ($this->addedFields() as $class => $fields) {
            $dto = $class::fromArray([]);
            foreach ($fields as $name => $default) {
                self::assertSame($default, $dto->$name, "$class::\$$name without the key");
            }
        }
    }

    /**
     * The backward compatibility promise of 2.1.0: the new parameters were appended and are all
     * optional, so code that constructs a DTO positionally keeps compiling and keeps working.
     */
    public function test_every_added_constructor_parameter_is_optional_and_comes_last(): void
    {
        foreach ($this->addedFields() as $class => $fields) {
            $params = (new ReflectionClass($class))->getConstructor()?->getParameters() ?? [];
            self::assertNotSame([], $params, "$class has no constructor");

            $names = array_map(static fn($p) => $p->getName(), $params);
            $added = array_keys($fields);
            self::assertSame($added, array_slice($names, -count($added)), "$class: added fields are not last");

            foreach ($params as $p) {
                if (in_array($p->getName(), $added, true)) {
                    self::assertTrue($p->isOptional(), "$class::\$" . $p->getName() . ' is not optional');
                }
            }
        }
    }

    public function test_sales_order_maps_the_new_amount_fields(): void
    {
        $dto = SalesOrderDTO::fromArray([
            'cost' => '12.50',
            'costCenterId' => 'cc-1',
            'vatAmount' => '19.00',
            'vatAmountInCompanyCurrency' => '19.00',
            'netAmountWithoutShippingCosts' => '100.00',
            'grossAmountWithoutShippingCosts' => '119.00',
            'lastStatusChangeUserId' => 'user-7',
            'templateLabel' => 'Standard',
        ]);

        self::assertSame('12.50', $dto->cost);
        self::assertSame('cc-1', $dto->costCenterId);
        self::assertSame('19.00', $dto->vatAmount);
        self::assertSame('100.00', $dto->netAmountWithoutShippingCosts);
        self::assertSame('119.00', $dto->grossAmountWithoutShippingCosts);
        self::assertSame('user-7', $dto->lastStatusChangeUserId);
        self::assertSame('Standard', $dto->templateLabel);
    }

    public function test_sales_invoice_maps_the_new_amount_fields(): void
    {
        $dto = SalesInvoiceDTO::fromArray([
            'vatAmount' => '7.00',
            'netAmountWithoutShippingCosts' => '100.00',
            'netAmountWithoutShippingCostsInCompanyCurrency' => '100.00',
            'grossAmountWithoutShippingCostsInCompanyCurrency' => '107.00',
            'lastStatusChangeUserId' => 'user-3',
        ]);

        self::assertSame('7.00', $dto->vatAmount);
        self::assertSame('100.00', $dto->netAmountWithoutShippingCosts);
        self::assertSame('100.00', $dto->netAmountWithoutShippingCostsInCompanyCurrency);
        self::assertSame('107.00', $dto->grossAmountWithoutShippingCostsInCompanyCurrency);
        self::assertSame('user-3', $dto->lastStatusChangeUserId);
    }

    public function test_quotation_maps_the_new_follow_up_and_reminder_fields(): void
    {
        $dto = QuotationDTO::fromArray([
            'vatAmount' => '38.00',
            'followupType' => 'SCHEDULED_DATE_REMINDER',
            'followupAutomaticInquire' => true,
            'followupCompleted' => true,
            'internalReminder' => true,
            'dateReminder' => 1766000000000,
            'reminderCalculationType' => 'AFTER_QUOTATION_START',
            'reminderDateCalculationQuantity' => 14,
            'reminderDateCalculationUnit' => 'DAY',
            'reminderSendType' => 'MAIL',
            'ccMailReminder' => 'sales@example.com',
            'ccUserReminder' => [['id' => 'user-1'], ['id' => 'user-2']],
            'taskTemplateId' => 'tpl-9',
        ]);

        self::assertSame('38.00', $dto->vatAmount);
        self::assertSame('SCHEDULED_DATE_REMINDER', $dto->followupType);
        self::assertTrue($dto->followupAutomaticInquire);
        self::assertTrue($dto->followupCompleted);
        self::assertTrue($dto->internalReminder);
        self::assertSame(1766000000000, $dto->dateReminder);
        self::assertSame('AFTER_QUOTATION_START', $dto->reminderCalculationType);
        self::assertSame(14, $dto->reminderDateCalculationQuantity);
        self::assertSame('DAY', $dto->reminderDateCalculationUnit);
        self::assertSame('MAIL', $dto->reminderSendType);
        self::assertSame('sales@example.com', $dto->ccMailReminder);
        self::assertCount(2, $dto->ccUserReminder);
        self::assertSame('tpl-9', $dto->taskTemplateId);

        // dateReminder follows the convention of every other date in this DTO: stored raw,
        // read through an accessor that converts the epoch milliseconds.
        self::assertSame('2025-12-17', $dto->getDateReminder()?->format('Y-m-d'));
        self::assertNull(QuotationDTO::fromArray([])->getDateReminder());
    }

    public function test_party_and_bank_account_map_their_new_fields(): void
    {
        self::assertTrue(PartyDTO::fromArray(['customerActive' => true])->customerActive);
        self::assertFalse(PartyDTO::fromArray(['customerActive' => false])->customerActive);

        $bank = BankAccountDTO::fromArray(['paymentProviderConnectionId' => 'ppc-1']);
        self::assertSame('ppc-1', $bank->paymentProviderConnectionId);
    }

    public function test_item_pick_hydrates_its_custom_attributes(): void
    {
        $dto = ItemPickDTO::fromArray([
            'customAttributes' => [
                ['attributeDefinitionId' => 'def-1', 'stringValue' => 'left shelf'],
            ],
        ]);

        self::assertCount(1, $dto->customAttributes);
        self::assertInstanceOf(CustomAttributeDTO::class, $dto->customAttributes[0]);
    }

    public function test_sales_order_item_hydrates_its_cost_centre_distribution(): void
    {
        $dto = SalesOrderItemDTO::fromArray([
            'costCenterItems' => [
                ['costCenterId' => 'cc-1', 'distributionPercentage' => '60'],
                ['costCenterId' => 'cc-2', 'distributionPercentage' => '40'],
            ],
        ]);

        self::assertCount(2, $dto->costCenterItems);
        self::assertInstanceOf(CostCenterWithDistributionPercentageDTO::class, $dto->costCenterItems[0]);
    }
}
