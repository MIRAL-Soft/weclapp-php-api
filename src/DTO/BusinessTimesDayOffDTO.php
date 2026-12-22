<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One day, or half day, that is not worked.
 *
 * Read as part of a business holidays calendar; the API has no endpoint of its own for it. A
 * day off that names an employee applies to that person alone, otherwise it applies to the
 * whole calendar.
 *
 * @see \miralsoft\weclapp\api\DTO\BusinessHolidaysDTO
 */
final class BusinessTimesDayOffDTO extends AbstractDTO
{
    /**
     * @param string      $id                 Internal weclapp ID (readOnly).
     * @param string      $version            Optimistic locking version string (readOnly).
     * @param int         $createdDate        Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate   Last modification timestamp in epoch milliseconds (readOnly).
     * @param int         $dayOffDate         The day itself, in epoch milliseconds.
     * @param string|null $dayOffTimePeriod   "ALL_DAY", "FIRST_HALF_OF_DAY" or "SECOND_HALF_OF_DAY".
     * @param string|null $description        What the day off is, e.g. the name of the holiday.
     * @param string|null $businessHolidaysId ID of the calendar the day off belongs to.
     * @param string|null $employeeId         ID of the employee it applies to, when it is not a general one.
     * @param string|null $absenceTypeId      ID of the absence type the day off is booked as.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly int $dayOffDate,
        public readonly ?string $dayOffTimePeriod,
        public readonly ?string $description,
        public readonly ?string $businessHolidaysId,
        public readonly ?string $employeeId,
        public readonly ?string $absenceTypeId,
    ) {
    }

    /**
     * Create a BusinessTimesDayOffDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                 self::str($data, 'id'),
            version:            self::str($data, 'version'),
            createdDate:        self::int($data, 'createdDate'),
            lastModifiedDate:   self::int($data, 'lastModifiedDate'),
            dayOffDate:         self::int($data, 'dayOffDate'),
            dayOffTimePeriod:   self::strOrNull($data, 'dayOffTimePeriod'),
            description:        self::strOrNull($data, 'description'),
            businessHolidaysId: self::strOrNull($data, 'businessHolidaysId'),
            employeeId:         self::strOrNull($data, 'employeeId'),
            absenceTypeId:      self::strOrNull($data, 'absenceTypeId'),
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
     * Returns $dayOffDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getDayOffDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['dayOffDate' => $this->dayOffDate], 'dayOffDate');
    }
}
