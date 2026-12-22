<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A rebate or surcharge, optionally limited to a customer, a channel or a period.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/rebate
 *
 * @see \miralsoft\weclapp\api\Resource\RebateResource
 */
final class RebateDTO extends AbstractDTO
{
    /**
     * @param string      $id                Internal weclapp ID (readOnly).
     * @param string      $version           Optimistic locking version string (readOnly).
     * @param int         $createdDate       Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate  Last modification timestamp in epoch milliseconds (readOnly).
     * @param list<array> $articleCategories Article categories (`articleCategory`), as bare id references.
     * @param string|null $customerId        Customer, as the ID of a `party` record.
     * @param string|null $description       Description.
     * @param int|null    $endDate           End date, in epoch milliseconds.
     * @param string|null $salesChannel      Sales channel: one of the 600 values the schema lists, e.g. "GROSS1".
     * @param int|null    $startDate         Start date, in epoch milliseconds.
     * @param string|null $type              Type: "ADDITIONAL_ABS", "ADDITION_PERCENT", "REDUCTION_ABS" or
     *                                       "REDUCTION_PERCENT".
     * @param string|null $value             Value, as a decimal string.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly array $articleCategories,
        public readonly ?string $customerId,
        public readonly ?string $description,
        public readonly ?int $endDate,
        public readonly ?string $salesChannel,
        public readonly ?int $startDate,
        public readonly ?string $type,
        public readonly ?string $value,
    ) {
    }

    /**
     * Create a RebateDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                self::str($data, 'id'),
            version:           self::str($data, 'version'),
            createdDate:       self::int($data, 'createdDate'),
            lastModifiedDate:  self::int($data, 'lastModifiedDate'),
            articleCategories: self::arr($data, 'articleCategories'),
            customerId:        self::strOrNull($data, 'customerId'),
            description:       self::strOrNull($data, 'description'),
            endDate:           self::intOrNull($data, 'endDate'),
            salesChannel:      self::strOrNull($data, 'salesChannel'),
            startDate:         self::intOrNull($data, 'startDate'),
            type:              self::strOrNull($data, 'type'),
            value:             self::strOrNull($data, 'value'),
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
     * Returns $endDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getEndDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['endDate' => $this->endDate], 'endDate');
    }

    /**
     * Returns $startDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getStartDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['startDate' => $this->startDate], 'startDate');
    }
}
