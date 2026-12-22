<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A calendar of the days that are not worked.
 *
 * Endpoint: /api/v2/businessHolidays
 *
 * @see \miralsoft\weclapp\api\Resource\BusinessHolidaysResource
 * @see \miralsoft\weclapp\api\DTO\BusinessTimesDayOffDTO
 */
final class BusinessHolidaysDTO extends AbstractDTO
{
    /**
     * @param string                       $id                   Internal weclapp ID (readOnly).
     * @param string                       $version              Optimistic locking version string (readOnly).
     * @param int                          $createdDate          Creation timestamp in epoch milliseconds (readOnly).
     * @param int                          $lastModifiedDate     Last modification timestamp in epoch milliseconds
     *                                                           (readOnly).
     * @param string                       $name                 The calendar as it is shown.
     * @param string|null                  $description          What the calendar covers.
     * @param list<BusinessTimesDayOffDTO> $businessTimesDayOffs The days off in the calendar, in the order the API
     *                                                           returns them.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $name,
        public readonly ?string $description,
        public readonly array $businessTimesDayOffs,
    ) {
    }

    /**
     * Create a BusinessHolidaysDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                   self::str($data, 'id'),
            version:              self::str($data, 'version'),
            createdDate:          self::int($data, 'createdDate'),
            lastModifiedDate:     self::int($data, 'lastModifiedDate'),
            name:                 self::str($data, 'name'),
            description:          self::strOrNull($data, 'description'),
            businessTimesDayOffs: array_map(
                static fn(array $item) => BusinessTimesDayOffDTO::fromArray($item),
                self::arr($data, 'businessTimesDayOffs'),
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
