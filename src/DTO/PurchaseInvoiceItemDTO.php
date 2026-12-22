<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One `purchaseInvoiceItem`, read as part of a `purchaseInvoice`.
 *
 * Mapped from the specification alone: the reference tenant holds no record that carries one.
 *
 * @see \miralsoft\weclapp\api\DTO\PurchaseInvoiceDTO
 */
final class PurchaseInvoiceItemDTO extends AbstractDTO
{
    /**
     * @param string $id Internal weclapp ID (readOnly).
     * @param string $version Optimistic locking version string (readOnly).
     * @param int $createdDate Creation timestamp in epoch milliseconds (readOnly).
     * @param int $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param string|null $articleId Article, as the ID of an `article` record.
     * @param string|null $note Note.
     * @param int|null $positionNumber Position number.
     * @param string|null $quantity Quantity, as a decimal string.
     * @param string|null $description Description, which may contain HTML.
     * @param bool|null $descriptionFixed Description fixed.
     * @param string|null $itemType Item type: "DEFAULT", "FREE_TEXT", "SAMPLE", "SERVICE" or "SERVICE_QUOTA".
     * @param bool|null $manualQuantity Manual quantity.
     * @param string|null $parentItemId ID of the parent item.
     * @param string|null $title Title.
     * @param string|null $unitId Unit, as the ID of a `unit` record.
     * @param string|null $discountPercentage Discount percentage, as a decimal string.
     * @param string|null $grossAmount Gross amount, as a decimal string (readOnly).
     * @param string|null $grossAmountInCompanyCurrency Gross amount in company currency, as a decimal string
     *     (readOnly).
     * @param bool|null $manualUnitPrice Manual unit price.
     * @param string|null $netAmount Net amount, as a decimal string (readOnly).
     * @param string|null $netAmountForStatistics Net amount for statistics, as a decimal string (readOnly).
     * @param string|null $netAmountForStatisticsInCompanyCurrency Net amount for statistics in company currency, as a
     *     decimal string (readOnly).
     * @param string|null $netAmountInCompanyCurrency Net amount in company currency, as a decimal string (readOnly).
     * @param list<ReductionAdditionItemDTO> $reductionAdditionItems Reduction addition items.
     * @param string|null $taxId Tax, as the ID of a `tax` record.
     * @param string|null $unitPrice Unit price, as a decimal string.
     * @param string|null $unitPriceInCompanyCurrency Unit price in company currency, as a decimal string (readOnly).
     * @param string|null $accountId Account, as the ID of a `ledgerAccount` record.
     * @param string|null $articleSupplySourceId Article supply source, as the ID of an `article` record (readOnly).
     * @param string|null $contractItemId ID of the contract item (readOnly).
     * @param string|null $cost2CostCenterId Cost2 cost center, as the ID of a `costCenter` record.
     * @param list<CostCenterWithDistributionPercentageDTO> $costCenterItems Cost center items.
     * @param string|null $costTypeId Cost type, as the ID of a `costType` record.
     * @param string|null $creditedInvoiceItemId ID of the credited invoice item.
     * @param int|null $deliveryDate Delivery date, in epoch milliseconds.
     * @param list<PurchaseInvoiceItemRelationshipDTO> $purchaseInvoiceItemRelationships Purchase invoice item
     *     relationships.
     * @param int|null $servicePeriodFromDate Service period from date, in epoch milliseconds.
     * @param int|null $servicePeriodToDate Service period to date, in epoch milliseconds.
     * @param int|null $shippingDate Shipping date, in epoch milliseconds.
     * @param list<CustomAttributeDTO> $customAttributes Custom attributes.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $articleId,
        public readonly ?string $note,
        public readonly ?int $positionNumber,
        public readonly ?string $quantity,
        public readonly ?string $description,
        public readonly ?bool $descriptionFixed,
        public readonly ?string $itemType,
        public readonly ?bool $manualQuantity,
        public readonly ?string $parentItemId,
        public readonly ?string $title,
        public readonly ?string $unitId,
        public readonly ?string $discountPercentage,
        public readonly ?string $grossAmount,
        public readonly ?string $grossAmountInCompanyCurrency,
        public readonly ?bool $manualUnitPrice,
        public readonly ?string $netAmount,
        public readonly ?string $netAmountForStatistics,
        public readonly ?string $netAmountForStatisticsInCompanyCurrency,
        public readonly ?string $netAmountInCompanyCurrency,
        public readonly array $reductionAdditionItems,
        public readonly ?string $taxId,
        public readonly ?string $unitPrice,
        public readonly ?string $unitPriceInCompanyCurrency,
        public readonly ?string $accountId,
        public readonly ?string $articleSupplySourceId,
        public readonly ?string $contractItemId,
        public readonly ?string $cost2CostCenterId,
        public readonly array $costCenterItems,
        public readonly ?string $costTypeId,
        public readonly ?string $creditedInvoiceItemId,
        public readonly ?int $deliveryDate,
        public readonly array $purchaseInvoiceItemRelationships,
        public readonly ?int $servicePeriodFromDate,
        public readonly ?int $servicePeriodToDate,
        public readonly ?int $shippingDate,
        public readonly array $customAttributes,
    ) {
    }

    /**
     * Create a PurchaseInvoiceItemDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                                      self::str($data, 'id'),
            version:                                 self::str($data, 'version'),
            createdDate:                             self::int($data, 'createdDate'),
            lastModifiedDate:                        self::int($data, 'lastModifiedDate'),
            articleId:                               self::strOrNull($data, 'articleId'),
            note:                                    self::strOrNull($data, 'note'),
            positionNumber:                          self::intOrNull($data, 'positionNumber'),
            quantity:                                self::strOrNull($data, 'quantity'),
            description:                             self::strOrNull($data, 'description'),
            descriptionFixed:                        isset($data['descriptionFixed'])
                ? self::bool($data, 'descriptionFixed')
                : null,
            itemType:                                self::strOrNull($data, 'itemType'),
            manualQuantity:                          isset($data['manualQuantity'])
                ? self::bool($data, 'manualQuantity')
                : null,
            parentItemId:                            self::strOrNull($data, 'parentItemId'),
            title:                                   self::strOrNull($data, 'title'),
            unitId:                                  self::strOrNull($data, 'unitId'),
            discountPercentage:                      self::strOrNull($data, 'discountPercentage'),
            grossAmount:                             self::strOrNull($data, 'grossAmount'),
            grossAmountInCompanyCurrency:            self::strOrNull($data, 'grossAmountInCompanyCurrency'),
            manualUnitPrice:                         isset($data['manualUnitPrice'])
                ? self::bool($data, 'manualUnitPrice')
                : null,
            netAmount:                               self::strOrNull($data, 'netAmount'),
            netAmountForStatistics:                  self::strOrNull($data, 'netAmountForStatistics'),
            netAmountForStatisticsInCompanyCurrency: self::strOrNull($data, 'netAmountForStatisticsInCompanyCurrency'),
            netAmountInCompanyCurrency:              self::strOrNull($data, 'netAmountInCompanyCurrency'),
            reductionAdditionItems:                  array_map(
                static fn(array $item) => ReductionAdditionItemDTO::fromArray($item),
                self::arr($data, 'reductionAdditionItems'),
            ),
            taxId:                                   self::strOrNull($data, 'taxId'),
            unitPrice:                               self::strOrNull($data, 'unitPrice'),
            unitPriceInCompanyCurrency:              self::strOrNull($data, 'unitPriceInCompanyCurrency'),
            accountId:                               self::strOrNull($data, 'accountId'),
            articleSupplySourceId:                   self::strOrNull($data, 'articleSupplySourceId'),
            contractItemId:                          self::strOrNull($data, 'contractItemId'),
            cost2CostCenterId:                       self::strOrNull($data, 'cost2CostCenterId'),
            costCenterItems:                         array_map(
                static fn(array $item) => CostCenterWithDistributionPercentageDTO::fromArray($item),
                self::arr($data, 'costCenterItems'),
            ),
            costTypeId:                              self::strOrNull($data, 'costTypeId'),
            creditedInvoiceItemId:                   self::strOrNull($data, 'creditedInvoiceItemId'),
            deliveryDate:                            self::intOrNull($data, 'deliveryDate'),
            purchaseInvoiceItemRelationships:        array_map(
                static fn(array $item) => PurchaseInvoiceItemRelationshipDTO::fromArray($item),
                self::arr($data, 'purchaseInvoiceItemRelationships'),
            ),
            servicePeriodFromDate:                   self::intOrNull($data, 'servicePeriodFromDate'),
            servicePeriodToDate:                     self::intOrNull($data, 'servicePeriodToDate'),
            shippingDate:                            self::intOrNull($data, 'shippingDate'),
            customAttributes:                        array_map(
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
     * Returns $deliveryDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getDeliveryDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['deliveryDate' => $this->deliveryDate], 'deliveryDate');
    }

    /**
     * Returns $servicePeriodFromDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getServicePeriodFromDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(
            ['servicePeriodFromDate' => $this->servicePeriodFromDate],
            'servicePeriodFromDate',
        );
    }

    /**
     * Returns $servicePeriodToDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getServicePeriodToDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['servicePeriodToDate' => $this->servicePeriodToDate], 'servicePeriodToDate');
    }

    /**
     * Returns $shippingDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getShippingDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['shippingDate' => $this->shippingDate], 'shippingDate');
    }
}
