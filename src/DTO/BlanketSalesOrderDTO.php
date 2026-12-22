<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A blanket order for one article, released in parts.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/blanketSalesOrder
 *
 * @see \miralsoft\weclapp\api\Resource\BlanketSalesOrderResource
 */
final class BlanketSalesOrderDTO extends AbstractDTO
{
    /**
     * @param string $id Internal weclapp ID (readOnly).
     * @param string $version Optimistic locking version string (readOnly).
     * @param int $createdDate Creation timestamp in epoch milliseconds (readOnly).
     * @param int $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param string $articleId Article, as the ID of an `article` record.
     * @param string $blanketSalesOrderNumber Blanket sales order number.
     * @param string|null $calculationMode Calculation mode: "ROUND_SUMS_TO_0_05".
     * @param string|null $commercialLanguage Commercial language.
     * @param list<CommissionSalesPartnerDTO> $commissionSalesPartners Commission sales partners.
     * @param string|null $creatorId Creator, as the ID of a `user` record (readOnly).
     * @param int $currencyConversionDate Currency conversion date, in epoch milliseconds (readOnly).
     * @param bool $currencyConversionLocked Currency conversion locked.
     * @param string|null $currencyConversionRate Currency conversion rate, as a decimal string.
     * @param string $customerId Customer, as the ID of a `party` record.
     * @param string|null $customerReference Customer reference.
     * @param string|null $defaultHeaderDiscount Default header discount, as a decimal string.
     * @param string|null $defaultHeaderSurcharge Default header surcharge, as a decimal string.
     * @param string|null $defaultShippingCarrierId Default shipping carrier, as the ID of a `shippingCarrier` record.
     * @param RecordAddressDTO|null $deliveryAddress Delivery address, or null when the API sends none.
     * @param EmailAddressesDTO|null $deliveryEmailAddresses Delivery email addresses, or null when the API sends
     *     none.
     * @param string|null $description Description, which may contain HTML.
     * @param string|null $discountPercentage Discount percentage, as a decimal string.
     * @param string|null $distributionChannel Distribution channel: one of the 600 values the schema lists, e.g.
     *     "GROSS1".
     * @param int $endDate End date, in epoch milliseconds.
     * @param bool|null $factoring Factoring.
     * @param string|null $fulfillmentProviderId Fulfillment provider, as the ID of a `fulfillmentProvider` record.
     * @param RecordAddressDTO|null $invoiceAddress Invoice address, or null when the API sends none.
     * @param string|null $invoiceRecipientId Invoice recipient, as the ID of a `party` record.
     * @param string|null $lastStatusChangeUserId Last status change user, as the ID of a `user` record (readOnly).
     * @param bool $manualUnitPrice Manual unit price.
     * @param string|null $nonStandardTaxId Non standard tax, as the ID of a `tax` record.
     * @param string|null $note Note.
     * @param int $orderDate Order date, in epoch milliseconds.
     * @param string|null $orderNumberAtCustomer Order number at customer.
     * @param string|null $orderQuantity Order quantity, as a decimal string.
     * @param string|null $paymentMethodId Payment method, as the ID of a `paymentMethod` record.
     * @param string|null $recipientCountryCode Recipient country code: one of the 260 values the schema lists, e.g.
     *     "AC".
     * @param RecordAddressDTO|null $recordAddress Record address, or null when the API sends none.
     * @param string|null $recordComment Record comment, which may contain HTML.
     * @param string|null $recordCurrencyId Record currency, as the ID of a `currency` record.
     * @param EmailAddressesDTO|null $recordEmailAddresses Record email addresses, or null when the API sends none.
     * @param string|null $recordFreeText Record free text, which may contain HTML.
     * @param string|null $recordOpening Record opening, which may contain HTML.
     * @param list<ReductionAdditionItemDTO> $reductionAdditionItems Reduction addition items (readOnly).
     * @param list<BlanketSalesOrderItemDTO> $releases Releases.
     * @param string|null $residualQuantity Residual quantity, as a decimal string (readOnly).
     * @param string|null $responsibleUserId Responsible user, as the ID of a `user` record.
     * @param EmailAddressesDTO|null $salesInvoiceEmailAddresses Sales invoice email addresses, or null when the API
     *     sends none.
     * @param bool $sentToRecipient Sent to recipient.
     * @param string|null $shipmentMethodId Shipment method, as the ID of a `shipmentMethod` record.
     * @param int $startDate Start date, in epoch milliseconds.
     * @param string|null $status Status: "CANCELLED", "CLOSED", "CONFIRMED" or "ENTRY_IN_PROGRESS" (readOnly).
     * @param list<StatusChangeDTO> $statusHistory Status history (readOnly).
     * @param list<string> $tags Tags.
     * @param string $taxId Tax, as the ID of a `tax` record.
     * @param string|null $termOfPaymentId Term of payment, as the ID of a `termOfPayment` record.
     * @param string|null $unitPrice Unit price, as a decimal string.
     * @param string|null $warehouseId Warehouse, as the ID of a `warehouse` record.
     * @param list<CustomAttributeDTO> $customAttributes Custom attributes.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $articleId,
        public readonly string $blanketSalesOrderNumber,
        public readonly ?string $calculationMode,
        public readonly ?string $commercialLanguage,
        public readonly array $commissionSalesPartners,
        public readonly ?string $creatorId,
        public readonly int $currencyConversionDate,
        public readonly bool $currencyConversionLocked,
        public readonly ?string $currencyConversionRate,
        public readonly string $customerId,
        public readonly ?string $customerReference,
        public readonly ?string $defaultHeaderDiscount,
        public readonly ?string $defaultHeaderSurcharge,
        public readonly ?string $defaultShippingCarrierId,
        public readonly ?RecordAddressDTO $deliveryAddress,
        public readonly ?EmailAddressesDTO $deliveryEmailAddresses,
        public readonly ?string $description,
        public readonly ?string $discountPercentage,
        public readonly ?string $distributionChannel,
        public readonly int $endDate,
        public readonly ?bool $factoring,
        public readonly ?string $fulfillmentProviderId,
        public readonly ?RecordAddressDTO $invoiceAddress,
        public readonly ?string $invoiceRecipientId,
        public readonly ?string $lastStatusChangeUserId,
        public readonly bool $manualUnitPrice,
        public readonly ?string $nonStandardTaxId,
        public readonly ?string $note,
        public readonly int $orderDate,
        public readonly ?string $orderNumberAtCustomer,
        public readonly ?string $orderQuantity,
        public readonly ?string $paymentMethodId,
        public readonly ?string $recipientCountryCode,
        public readonly ?RecordAddressDTO $recordAddress,
        public readonly ?string $recordComment,
        public readonly ?string $recordCurrencyId,
        public readonly ?EmailAddressesDTO $recordEmailAddresses,
        public readonly ?string $recordFreeText,
        public readonly ?string $recordOpening,
        public readonly array $reductionAdditionItems,
        public readonly array $releases,
        public readonly ?string $residualQuantity,
        public readonly ?string $responsibleUserId,
        public readonly ?EmailAddressesDTO $salesInvoiceEmailAddresses,
        public readonly bool $sentToRecipient,
        public readonly ?string $shipmentMethodId,
        public readonly int $startDate,
        public readonly ?string $status,
        public readonly array $statusHistory,
        public readonly array $tags,
        public readonly string $taxId,
        public readonly ?string $termOfPaymentId,
        public readonly ?string $unitPrice,
        public readonly ?string $warehouseId,
        public readonly array $customAttributes,
    ) {
    }

    /**
     * Create a BlanketSalesOrderDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        $deliveryAddress = isset($data['deliveryAddress']) && is_array($data['deliveryAddress'])
            ? RecordAddressDTO::fromArray($data['deliveryAddress'])
            : null;

        $deliveryEmailAddresses = isset($data['deliveryEmailAddresses']) && is_array($data['deliveryEmailAddresses'])
            ? EmailAddressesDTO::fromArray($data['deliveryEmailAddresses'])
            : null;

        $invoiceAddress = isset($data['invoiceAddress']) && is_array($data['invoiceAddress'])
            ? RecordAddressDTO::fromArray($data['invoiceAddress'])
            : null;

        $recordAddress = isset($data['recordAddress']) && is_array($data['recordAddress'])
            ? RecordAddressDTO::fromArray($data['recordAddress'])
            : null;

        $recordEmailAddresses = isset($data['recordEmailAddresses']) && is_array($data['recordEmailAddresses'])
            ? EmailAddressesDTO::fromArray($data['recordEmailAddresses'])
            : null;

        $salesInvoiceEmailAddresses = isset($data['salesInvoiceEmailAddresses'])
            && is_array($data['salesInvoiceEmailAddresses'])
            ? EmailAddressesDTO::fromArray($data['salesInvoiceEmailAddresses'])
            : null;

        return new static(
            id:                         self::str($data, 'id'),
            version:                    self::str($data, 'version'),
            createdDate:                self::int($data, 'createdDate'),
            lastModifiedDate:           self::int($data, 'lastModifiedDate'),
            articleId:                  self::str($data, 'articleId'),
            blanketSalesOrderNumber:    self::str($data, 'blanketSalesOrderNumber'),
            calculationMode:            self::strOrNull($data, 'calculationMode'),
            commercialLanguage:         self::strOrNull($data, 'commercialLanguage'),
            commissionSalesPartners:    array_map(
                static fn(array $item) => CommissionSalesPartnerDTO::fromArray($item),
                self::arr($data, 'commissionSalesPartners'),
            ),
            creatorId:                  self::strOrNull($data, 'creatorId'),
            currencyConversionDate:     self::int($data, 'currencyConversionDate'),
            currencyConversionLocked:   self::bool($data, 'currencyConversionLocked'),
            currencyConversionRate:     self::strOrNull($data, 'currencyConversionRate'),
            customerId:                 self::str($data, 'customerId'),
            customerReference:          self::strOrNull($data, 'customerReference'),
            defaultHeaderDiscount:      self::strOrNull($data, 'defaultHeaderDiscount'),
            defaultHeaderSurcharge:     self::strOrNull($data, 'defaultHeaderSurcharge'),
            defaultShippingCarrierId:   self::strOrNull($data, 'defaultShippingCarrierId'),
            deliveryAddress:            $deliveryAddress,
            deliveryEmailAddresses:     $deliveryEmailAddresses,
            description:                self::strOrNull($data, 'description'),
            discountPercentage:         self::strOrNull($data, 'discountPercentage'),
            distributionChannel:        self::strOrNull($data, 'distributionChannel'),
            endDate:                    self::int($data, 'endDate'),
            factoring:                  isset($data['factoring']) ? self::bool($data, 'factoring') : null,
            fulfillmentProviderId:      self::strOrNull($data, 'fulfillmentProviderId'),
            invoiceAddress:             $invoiceAddress,
            invoiceRecipientId:         self::strOrNull($data, 'invoiceRecipientId'),
            lastStatusChangeUserId:     self::strOrNull($data, 'lastStatusChangeUserId'),
            manualUnitPrice:            self::bool($data, 'manualUnitPrice'),
            nonStandardTaxId:           self::strOrNull($data, 'nonStandardTaxId'),
            note:                       self::strOrNull($data, 'note'),
            orderDate:                  self::int($data, 'orderDate'),
            orderNumberAtCustomer:      self::strOrNull($data, 'orderNumberAtCustomer'),
            orderQuantity:              self::strOrNull($data, 'orderQuantity'),
            paymentMethodId:            self::strOrNull($data, 'paymentMethodId'),
            recipientCountryCode:       self::strOrNull($data, 'recipientCountryCode'),
            recordAddress:              $recordAddress,
            recordComment:              self::strOrNull($data, 'recordComment'),
            recordCurrencyId:           self::strOrNull($data, 'recordCurrencyId'),
            recordEmailAddresses:       $recordEmailAddresses,
            recordFreeText:             self::strOrNull($data, 'recordFreeText'),
            recordOpening:              self::strOrNull($data, 'recordOpening'),
            reductionAdditionItems:     array_map(
                static fn(array $item) => ReductionAdditionItemDTO::fromArray($item),
                self::arr($data, 'reductionAdditionItems'),
            ),
            releases:                   array_map(
                static fn(array $item) => BlanketSalesOrderItemDTO::fromArray($item),
                self::arr($data, 'releases'),
            ),
            residualQuantity:           self::strOrNull($data, 'residualQuantity'),
            responsibleUserId:          self::strOrNull($data, 'responsibleUserId'),
            salesInvoiceEmailAddresses: $salesInvoiceEmailAddresses,
            sentToRecipient:            self::bool($data, 'sentToRecipient'),
            shipmentMethodId:           self::strOrNull($data, 'shipmentMethodId'),
            startDate:                  self::int($data, 'startDate'),
            status:                     self::strOrNull($data, 'status'),
            statusHistory:              array_map(
                static fn(array $item) => StatusChangeDTO::fromArray($item),
                self::arr($data, 'statusHistory'),
            ),
            tags:                       self::arr($data, 'tags'),
            taxId:                      self::str($data, 'taxId'),
            termOfPaymentId:            self::strOrNull($data, 'termOfPaymentId'),
            unitPrice:                  self::strOrNull($data, 'unitPrice'),
            warehouseId:                self::strOrNull($data, 'warehouseId'),
            customAttributes:           array_map(
                static fn(array $item) => CustomAttributeDTO::fromArray($item),
                self::arr($data, 'customAttributes'),
            ),
        );
    }

    /**
     * Returns the creation date as a DateTimeImmutable object in UTC.
     */
    public function getCreatedAt(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['createdDate' => $this->createdDate], 'createdDate');
    }

    /**
     * Returns the last modification date as a DateTimeImmutable object in UTC.
     */
    public function getLastModifiedAt(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['lastModifiedDate' => $this->lastModifiedDate], 'lastModifiedDate');
    }

    /**
     * Returns $currencyConversionDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getCurrencyConversionDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(
            ['currencyConversionDate' => $this->currencyConversionDate],
            'currencyConversionDate',
        );
    }

    /**
     * Returns $endDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getEndDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['endDate' => $this->endDate], 'endDate');
    }

    /**
     * Returns $orderDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getOrderDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['orderDate' => $this->orderDate], 'orderDate');
    }

    /**
     * Returns $startDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getStartDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['startDate' => $this->startDate], 'startDate');
    }
}
