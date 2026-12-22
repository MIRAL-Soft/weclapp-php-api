<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * The surcharges and margins a sales price is calculated with.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/priceCalculationParameter
 *
 * @see \miralsoft\weclapp\api\Resource\PriceCalculationParameterResource
 */
final class PriceCalculationParameterDTO extends AbstractDTO
{
    /**
     * @param string      $id                      Internal weclapp ID (readOnly).
     * @param string      $version                 Optimistic locking version string (readOnly).
     * @param int         $createdDate             Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate        Last modification timestamp in epoch milliseconds (readOnly).
     * @param string|null $articleCategoryId       Article category, as the ID of an `articleCategory` record.
     * @param string|null $articleId               Article, as the ID of an `article` record.
     * @param string|null $fixSurcharge            Fix surcharge, as a decimal string.
     * @param string|null $fromScale               From scale, as a decimal string.
     * @param string|null $lowerPurchasePriceBound Lower purchase price bound, as a decimal string.
     * @param string|null $margin                  Margin, as a decimal string.
     * @param string|null $percentSurcharge        Percent surcharge, as a decimal string.
     * @param string|null $profit                  Profit, as a decimal string.
     * @param string|null $salesChannel            Sales channel: one of the 600 values the schema lists, e.g.
     *                                             "GROSS1".
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $articleCategoryId,
        public readonly ?string $articleId,
        public readonly ?string $fixSurcharge,
        public readonly ?string $fromScale,
        public readonly ?string $lowerPurchasePriceBound,
        public readonly ?string $margin,
        public readonly ?string $percentSurcharge,
        public readonly ?string $profit,
        public readonly ?string $salesChannel,
    ) {
    }

    /**
     * Create a PriceCalculationParameterDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                      self::str($data, 'id'),
            version:                 self::str($data, 'version'),
            createdDate:             self::int($data, 'createdDate'),
            lastModifiedDate:        self::int($data, 'lastModifiedDate'),
            articleCategoryId:       self::strOrNull($data, 'articleCategoryId'),
            articleId:               self::strOrNull($data, 'articleId'),
            fixSurcharge:            self::strOrNull($data, 'fixSurcharge'),
            fromScale:               self::strOrNull($data, 'fromScale'),
            lowerPurchasePriceBound: self::strOrNull($data, 'lowerPurchasePriceBound'),
            margin:                  self::strOrNull($data, 'margin'),
            percentSurcharge:        self::strOrNull($data, 'percentSurcharge'),
            profit:                  self::strOrNull($data, 'profit'),
            salesChannel:            self::strOrNull($data, 'salesChannel'),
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
