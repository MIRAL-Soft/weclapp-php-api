<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * Who picks, packs and ships: the tenant's own warehouse or an outside service.
 *
 * Endpoint: /api/v2/fulfillmentProvider
 *
 * @see \miralsoft\weclapp\api\Resource\FulfillmentProviderResource
 */
final class FulfillmentProviderDTO extends AbstractDTO
{
    /**
     * @param string      $id                      Internal weclapp ID (readOnly).
     * @param string      $version                 Optimistic locking version string (readOnly).
     * @param int         $createdDate             Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate        Last modification timestamp in epoch milliseconds (readOnly).
     * @param string      $name                    The provider as it is shown.
     * @param string|null $fulfillmentProviderType "INTERNAL", "EXTERNAL" or "AMAZON".
     * @param string|null $warehouseId             ID of the warehouse the provider ships from, for an internal one.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $name,
        public readonly ?string $fulfillmentProviderType,
        public readonly ?string $warehouseId,
    ) {
    }

    /**
     * Create a FulfillmentProviderDTO from a raw weclapp API response array.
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
            name:                    self::str($data, 'name'),
            fulfillmentProviderType: self::strOrNull($data, 'fulfillmentProviderType'),
            warehouseId:             self::strOrNull($data, 'warehouseId'),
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
