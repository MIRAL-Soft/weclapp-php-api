<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One `purchaseInvoiceShippingCostItem`, read as part of a `purchaseInvoice`.
 *
 * Mapped from the specification alone: the reference tenant holds no record that carries one.
 *
 * @see \miralsoft\weclapp\api\DTO\PurchaseInvoiceDTO
 */
final class PurchaseInvoiceShippingCostItemDTO extends AbstractDTO
{
    /**
     * @param string $id Internal weclapp ID (readOnly).
     * @param string $version Optimistic locking version string (readOnly).
     * @param int $createdDate Creation timestamp in epoch milliseconds (readOnly).
     * @param int $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param string|null $articleId Article, as the ID of an `article` record.
     * @param string|null $discountPercentage Discount percentage, as a decimal string.
     * @param string|null $grossAmount Gross amount, as a decimal string (readOnly).
     * @param string|null $grossAmountInCompanyCurrency Gross amount in company currency, as a decimal string
     *     (readOnly).
     * @param bool $manualUnitPrice Manual unit price.
     * @param string|null $netAmount Net amount, as a decimal string (readOnly).
     * @param string|null $netAmountInCompanyCurrency Net amount in company currency, as a decimal string (readOnly).
     * @param list<ReductionAdditionItemDTO> $reductionAdditionItems Reduction addition items (readOnly).
     * @param string|null $taxId Tax, as the ID of a `tax` record.
     * @param string|null $unitPrice Unit price, as a decimal string.
     * @param string|null $unitPriceInCompanyCurrency Unit price in company currency, as a decimal string (readOnly).
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $articleId,
        public readonly ?string $discountPercentage,
        public readonly ?string $grossAmount,
        public readonly ?string $grossAmountInCompanyCurrency,
        public readonly bool $manualUnitPrice,
        public readonly ?string $netAmount,
        public readonly ?string $netAmountInCompanyCurrency,
        public readonly array $reductionAdditionItems,
        public readonly ?string $taxId,
        public readonly ?string $unitPrice,
        public readonly ?string $unitPriceInCompanyCurrency,
    ) {
    }

    /**
     * Create a PurchaseInvoiceShippingCostItemDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                           self::str($data, 'id'),
            version:                      self::str($data, 'version'),
            createdDate:                  self::int($data, 'createdDate'),
            lastModifiedDate:             self::int($data, 'lastModifiedDate'),
            articleId:                    self::strOrNull($data, 'articleId'),
            discountPercentage:           self::strOrNull($data, 'discountPercentage'),
            grossAmount:                  self::strOrNull($data, 'grossAmount'),
            grossAmountInCompanyCurrency: self::strOrNull($data, 'grossAmountInCompanyCurrency'),
            manualUnitPrice:              self::bool($data, 'manualUnitPrice'),
            netAmount:                    self::strOrNull($data, 'netAmount'),
            netAmountInCompanyCurrency:   self::strOrNull($data, 'netAmountInCompanyCurrency'),
            reductionAdditionItems:       array_map(
                static fn(array $item) => ReductionAdditionItemDTO::fromArray($item),
                self::arr($data, 'reductionAdditionItems'),
            ),
            taxId:                        self::strOrNull($data, 'taxId'),
            unitPrice:                    self::strOrNull($data, 'unitPrice'),
            unitPriceInCompanyCurrency:   self::strOrNull($data, 'unitPriceInCompanyCurrency'),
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
}
