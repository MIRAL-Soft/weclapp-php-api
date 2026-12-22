<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A supplier's own record of an article: their number for it, their prices and their lead time.
 *
 * Not to be confused with {@see SupplySourceDTO}, which is only the link an article carries to
 * one of these records together with its priority.
 *
 * Endpoint: /api/v2/articleSupplySource
 *
 * @see \miralsoft\weclapp\api\Resource\ArticleSupplySourceResource
 * @see \miralsoft\weclapp\api\DTO\ArticlePriceDTO
 * @see \miralsoft\weclapp\api\DTO\SupplySourceDTO
 */
final class ArticleSupplySourceDTO extends AbstractDTO
{
    /**
     * @param string                   $id                             Internal weclapp ID (readOnly).
     * @param string                   $version                        Optimistic locking version string (readOnly).
     * @param int                      $createdDate                    Creation timestamp in epoch milliseconds
     *                                                                 (readOnly).
     * @param int                      $lastModifiedDate               Last modification timestamp in epoch milliseconds
     *                                                                 (readOnly).
     * @param string                   $articleNumber                  The supplier's own number for the article.
     * @param string                   $name                           The article as the supplier names it.
     * @param string|null              $description                    The supplier's description, which may contain
     *                                                                 HTML.
     * @param string|null              $shortDescription1              First short description line.
     * @param string|null              $shortDescription2              Second short description line.
     * @param string|null              $ean                            European Article Number, if the supplier gives
     *                                                                 one.
     * @param string|null              $manufacturerPartNumber         The manufacturer's part number.
     * @param string|null              $matchCode                      Short search key for the record.
     * @param string|null              $internalNote                   Internal note, which may contain HTML.
     * @param string                   $unitId                         ID of the unit the supplier sells the article in.
     * @param string|null              $supplierId                     ID of the party this supply source belongs to.
     * @param string|null              $supplierStockQuantity          Quantity the supplier reports on hand, as a
     *                                                                 decimal string.
     * @param string|null              $fixedPurchaseQuantity          Quantity that must be ordered in one go, as a
     *                                                                 decimal string.
     * @param string|null              $minimumPurchaseQuantity        Smallest quantity the supplier accepts, as a
     *                                                                 decimal string.
     * @param int|null                 $procurementLeadDays            Days the supplier needs between order and
     *                                                                 delivery.
     * @param string|null              $taxRateType                    "STANDARD", "REDUCED", "SLIGHTLY_REDUCED",
     *                                                                 "SUPER_REDUCED" or "ZERO".
     * @param bool                     $dropshippingPossible           Whether the supplier will ship straight to the
     *                                                                 customer.
     * @param bool                     $ignoreInDropshippingAutomation Whether automatic dropshipping skips this supply
     *                                                                 source.
     * @param list<ArticlePriceDTO>    $articlePrices                  The supplier's purchase prices. weclapp returns
     *                                                                 these in the price shape used everywhere else,
     *                                                                 minus the sales channel and the article
     *                                                                 reference, so both of those read as null here.
     * @param list<CustomAttributeDTO> $customAttributes               Values of the custom attributes defined for this
     *                                                                 entity.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $articleNumber,
        public readonly string $name,
        public readonly ?string $description,
        public readonly ?string $shortDescription1,
        public readonly ?string $shortDescription2,
        public readonly ?string $ean,
        public readonly ?string $manufacturerPartNumber,
        public readonly ?string $matchCode,
        public readonly ?string $internalNote,
        public readonly string $unitId,
        public readonly ?string $supplierId,
        public readonly ?string $supplierStockQuantity,
        public readonly ?string $fixedPurchaseQuantity,
        public readonly ?string $minimumPurchaseQuantity,
        public readonly ?int $procurementLeadDays,
        public readonly ?string $taxRateType,
        public readonly bool $dropshippingPossible,
        public readonly bool $ignoreInDropshippingAutomation,
        public readonly array $articlePrices,
        public readonly array $customAttributes,
    ) {
    }

    /**
     * Create a ArticleSupplySourceDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                             self::str($data, 'id'),
            version:                        self::str($data, 'version'),
            createdDate:                    self::int($data, 'createdDate'),
            lastModifiedDate:               self::int($data, 'lastModifiedDate'),
            articleNumber:                  self::str($data, 'articleNumber'),
            name:                           self::str($data, 'name'),
            description:                    self::strOrNull($data, 'description'),
            shortDescription1:              self::strOrNull($data, 'shortDescription1'),
            shortDescription2:              self::strOrNull($data, 'shortDescription2'),
            ean:                            self::strOrNull($data, 'ean'),
            manufacturerPartNumber:         self::strOrNull($data, 'manufacturerPartNumber'),
            matchCode:                      self::strOrNull($data, 'matchCode'),
            internalNote:                   self::strOrNull($data, 'internalNote'),
            unitId:                         self::str($data, 'unitId'),
            supplierId:                     self::strOrNull($data, 'supplierId'),
            supplierStockQuantity:          self::strOrNull($data, 'supplierStockQuantity'),
            fixedPurchaseQuantity:          self::strOrNull($data, 'fixedPurchaseQuantity'),
            minimumPurchaseQuantity:        self::strOrNull($data, 'minimumPurchaseQuantity'),
            procurementLeadDays:            self::intOrNull($data, 'procurementLeadDays'),
            taxRateType:                    self::strOrNull($data, 'taxRateType'),
            dropshippingPossible:           self::bool($data, 'dropshippingPossible'),
            ignoreInDropshippingAutomation: self::bool($data, 'ignoreInDropshippingAutomation'),
            articlePrices:                  array_map(
                static fn(array $item) => ArticlePriceDTO::fromArray($item),
                self::arr($data, 'articlePrices'),
            ),
            customAttributes:               array_map(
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
}
