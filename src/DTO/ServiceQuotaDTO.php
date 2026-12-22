<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A prepaid amount of service time a customer can draw on.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/serviceQuota
 *
 * @see \miralsoft\weclapp\api\Resource\ServiceQuotaResource
 */
final class ServiceQuotaDTO extends AbstractDTO
{
    /**
     * @param string $id Internal weclapp ID (readOnly).
     * @param string $version Optimistic locking version string (readOnly).
     * @param int $createdDate Creation timestamp in epoch milliseconds (readOnly).
     * @param int $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param string $articleId Article, as the ID of an `article` record (readOnly).
     * @param int|null $billableQuantitySeconds Billable quantity seconds (readOnly).
     * @param string $customerId Customer, as the ID of a `party` record (readOnly).
     * @param string|null $description Description, which may contain HTML.
     * @param string $name Name.
     * @param int $quantitySeconds Quantity seconds (readOnly).
     * @param string $serviceQuotaNumber Service quota number (readOnly).
     * @param list<ServiceQuotaRelationshipDTO> $serviceQuotaRelationships Service quota relationships (readOnly).
     * @param string|null $status Status: "CLOSED" or "OPEN" (readOnly).
     * @param list<StatusChangeDTO> $statusHistory Status history (readOnly).
     * @param int $validFromDate Valid from date, in epoch milliseconds (readOnly).
     * @param int $validUntilDate Valid until date, in epoch milliseconds (readOnly).
     * @param list<CustomAttributeDTO> $customAttributes Custom attributes.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $articleId,
        public readonly ?int $billableQuantitySeconds,
        public readonly string $customerId,
        public readonly ?string $description,
        public readonly string $name,
        public readonly int $quantitySeconds,
        public readonly string $serviceQuotaNumber,
        public readonly array $serviceQuotaRelationships,
        public readonly ?string $status,
        public readonly array $statusHistory,
        public readonly int $validFromDate,
        public readonly int $validUntilDate,
        public readonly array $customAttributes,
    ) {
    }

    /**
     * Create a ServiceQuotaDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                        self::str($data, 'id'),
            version:                   self::str($data, 'version'),
            createdDate:               self::int($data, 'createdDate'),
            lastModifiedDate:          self::int($data, 'lastModifiedDate'),
            articleId:                 self::str($data, 'articleId'),
            billableQuantitySeconds:   self::intOrNull($data, 'billableQuantitySeconds'),
            customerId:                self::str($data, 'customerId'),
            description:               self::strOrNull($data, 'description'),
            name:                      self::str($data, 'name'),
            quantitySeconds:           self::int($data, 'quantitySeconds'),
            serviceQuotaNumber:        self::str($data, 'serviceQuotaNumber'),
            serviceQuotaRelationships: array_map(
                static fn(array $item) => ServiceQuotaRelationshipDTO::fromArray($item),
                self::arr($data, 'serviceQuotaRelationships'),
            ),
            status:                    self::strOrNull($data, 'status'),
            statusHistory:             array_map(
                static fn(array $item) => StatusChangeDTO::fromArray($item),
                self::arr($data, 'statusHistory'),
            ),
            validFromDate:             self::int($data, 'validFromDate'),
            validUntilDate:            self::int($data, 'validUntilDate'),
            customAttributes:          array_map(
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
     * Returns $validFromDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getValidFromDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['validFromDate' => $this->validFromDate], 'validFromDate');
    }

    /**
     * Returns $validUntilDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getValidUntilDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['validUntilDate' => $this->validUntilDate], 'validUntilDate');
    }
}
