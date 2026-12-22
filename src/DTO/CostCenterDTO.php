<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A cost center.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/costCenter
 *
 * @see \miralsoft\weclapp\api\Resource\CostCenterResource
 */
final class CostCenterDTO extends AbstractDTO
{
    /**
     * @param string      $id                Internal weclapp ID (readOnly).
     * @param string      $version           Optimistic locking version string (readOnly).
     * @param int         $createdDate       Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate  Last modification timestamp in epoch milliseconds (readOnly).
     * @param string|null $costCenterGroupId Cost center group, as the ID of a configurable list entry.
     * @param string      $costCenterNumber  Cost center number.
     * @param string|null $costCenterType    Cost center type: "DIRECT_COST_CENTER", "INDIRECT_COST_CENTER" or
     *                                       "SERVICE_COST_CENTER".
     * @param string|null $description       Description.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $costCenterGroupId,
        public readonly string $costCenterNumber,
        public readonly ?string $costCenterType,
        public readonly ?string $description,
    ) {
    }

    /**
     * Create a CostCenterDTO from a raw weclapp API response array.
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
            costCenterGroupId: self::strOrNull($data, 'costCenterGroupId'),
            costCenterNumber:  self::str($data, 'costCenterNumber'),
            costCenterType:    self::strOrNull($data, 'costCenterType'),
            description:       self::strOrNull($data, 'description'),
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
