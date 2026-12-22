<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One stretch of attendance of an employee, with its breaks.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/attendance
 *
 * @see \miralsoft\weclapp\api\Resource\AttendanceResource
 */
final class AttendanceDTO extends AbstractDTO
{
    /**
     * @param string                   $id               Internal weclapp ID (readOnly).
     * @param string                   $version          Optimistic locking version string (readOnly).
     * @param int                      $createdDate      Creation timestamp in epoch milliseconds (readOnly).
     * @param int                      $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param list<AttendanceBreakDTO> $breaks           Breaks.
     * @param string                   $employeeId       Employee, as the ID of an `employee` record.
     * @param int|null                 $endTime          End time, in epoch milliseconds.
     * @param int                      $startTime        Start time, in epoch milliseconds.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly array $breaks,
        public readonly string $employeeId,
        public readonly ?int $endTime,
        public readonly int $startTime,
    ) {
    }

    /**
     * Create a AttendanceDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:               self::str($data, 'id'),
            version:          self::str($data, 'version'),
            createdDate:      self::int($data, 'createdDate'),
            lastModifiedDate: self::int($data, 'lastModifiedDate'),
            breaks:           array_map(
                static fn(array $item) => AttendanceBreakDTO::fromArray($item),
                self::arr($data, 'breaks'),
            ),
            employeeId:       self::str($data, 'employeeId'),
            endTime:          self::intOrNull($data, 'endTime'),
            startTime:        self::int($data, 'startTime'),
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
     * Returns $endTime as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getEndTime(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['endTime' => $this->endTime], 'endTime');
    }

    /**
     * Returns $startTime as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getStartTime(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['startTime' => $this->startTime], 'startTime');
    }
}
