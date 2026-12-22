<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A sales region a party can be assigned to.
 *
 * Endpoint: /api/v2/region
 *
 * Fields marked as not populated in the reference tenant exist in the specification but were
 * absent from every record read while this DTO was written. They are mapped all the same.
 *
 * @see \miralsoft\weclapp\api\Resource\RegionResource
 */
final class RegionDTO extends AbstractDTO
{
    /**
     * @param string      $id                Internal weclapp ID (readOnly).
     * @param string      $version           Optimistic locking version string (readOnly).
     * @param int         $createdDate       Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate  Last modification timestamp in epoch milliseconds (readOnly).
     * @param string      $name              The region as it is shown in the user interface.
     * @param string|null $matchCode         Short code used to match the region.
     * @param string|null $countryCode       ISO 3166 country code the region belongs to.
     * @param string|null $description       Free text. Not populated on any record in the reference tenant.
     * @param string|null $responsibleUserId ID of the responsible user. Not populated on any record in the reference
                                             tenant.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $name,
        public readonly ?string $matchCode,
        public readonly ?string $countryCode,
        public readonly ?string $description,
        public readonly ?string $responsibleUserId,
    ) {
    }

    /**
     * Create a RegionDTO from a raw weclapp API response array.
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
            name:              self::str($data, 'name'),
            matchCode:         self::strOrNull($data, 'matchCode'),
            countryCode:       self::strOrNull($data, 'countryCode'),
            description:       self::strOrNull($data, 'description'),
            responsibleUserId: self::strOrNull($data, 'responsibleUserId'),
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
