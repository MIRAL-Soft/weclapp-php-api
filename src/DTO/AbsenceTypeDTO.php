<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A kind of absence, such as leave or sickness, and how it counts.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/absenceType
 *
 * @see \miralsoft\weclapp\api\Resource\AbsenceTypeResource
 */
final class AbsenceTypeDTO extends AbstractDTO
{
    /**
     * @param string      $id                           Internal weclapp ID (readOnly).
     * @param string      $version                      Optimistic locking version string (readOnly).
     * @param int         $createdDate                  Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate             Last modification timestamp in epoch milliseconds (readOnly).
     * @param string      $abbreviation                 Abbreviation.
     * @param bool        $active                       Active.
     * @param bool        $allowHalfDayRequests         Allow half day requests.
     * @param string|null $color                        Color: one of the 17 values the schema lists, e.g.
     *                                                  "CALENDAR_BLUE".
     * @param bool        $ignoredInResourceUtilization Ignored in resource utilization.
     * @param string      $name                         Name.
     * @param bool        $reducesLeaveEntitlement      Reduces leave entitlement.
     * @param bool        $workTimeTrackingNecessary    Work time tracking necessary.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $abbreviation,
        public readonly bool $active,
        public readonly bool $allowHalfDayRequests,
        public readonly ?string $color,
        public readonly bool $ignoredInResourceUtilization,
        public readonly string $name,
        public readonly bool $reducesLeaveEntitlement,
        public readonly bool $workTimeTrackingNecessary,
    ) {
    }

    /**
     * Create a AbsenceTypeDTO from a raw weclapp API response array.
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
            abbreviation:                 self::str($data, 'abbreviation'),
            active:                       self::bool($data, 'active'),
            allowHalfDayRequests:         self::bool($data, 'allowHalfDayRequests'),
            color:                        self::strOrNull($data, 'color'),
            ignoredInResourceUtilization: self::bool($data, 'ignoredInResourceUtilization'),
            name:                         self::str($data, 'name'),
            reducesLeaveEntitlement:      self::bool($data, 'reducesLeaveEntitlement'),
            workTimeTrackingNecessary:    self::bool($data, 'workTimeTrackingNecessary'),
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
