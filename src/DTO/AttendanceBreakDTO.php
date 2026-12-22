<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One `attendanceBreak`, read as part of an `attendance`.
 *
 * Mapped from the specification alone: the reference tenant holds no record that carries one.
 *
 * @see \miralsoft\weclapp\api\DTO\AttendanceDTO
 */
final class AttendanceBreakDTO extends AbstractDTO
{
    /**
     * @param string   $id               Internal weclapp ID (readOnly).
     * @param string   $version          Optimistic locking version string (readOnly).
     * @param int      $createdDate      Creation timestamp in epoch milliseconds (readOnly).
     * @param int      $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param int|null $endDate          End date, in epoch milliseconds.
     * @param int      $startDate        Start date, in epoch milliseconds.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?int $endDate,
        public readonly int $startDate,
    ) {
    }

    /**
     * Create a AttendanceBreakDTO from a raw weclapp API response array.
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
            endDate:          self::intOrNull($data, 'endDate'),
            startDate:        self::int($data, 'startDate'),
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
