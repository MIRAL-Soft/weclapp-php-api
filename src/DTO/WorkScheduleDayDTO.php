<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One weekday within a work schedule profile.
 *
 * Read as part of a work schedule profile; the API has no endpoint of its own for it. All four
 * times are minutes, counted from midnight for the start and end and as a plain duration for
 * the break and the work time.
 *
 * @see \miralsoft\weclapp\api\DTO\WorkScheduleProfileDTO
 */
final class WorkScheduleDayDTO extends AbstractDTO
{
    /**
     * @param string      $id                     Internal weclapp ID (readOnly).
     * @param string      $version                Optimistic locking version string (readOnly).
     * @param int         $createdDate            Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate       Last modification timestamp in epoch milliseconds (readOnly).
     * @param string|null $day                    "MONDAY" through "SUNDAY".
     * @param int|null    $startTimeInMinutes     Start of the working day, in minutes after midnight.
     * @param int|null    $endTimeInMinutes       End of the working day, in minutes after midnight.
     * @param int|null    $breakDurationInMinutes Unpaid break within the day, in minutes.
     * @param int|null    $workDurationInMinutes  Working time of the day, in minutes.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $day,
        public readonly ?int $startTimeInMinutes,
        public readonly ?int $endTimeInMinutes,
        public readonly ?int $breakDurationInMinutes,
        public readonly ?int $workDurationInMinutes,
    ) {
    }

    /**
     * Create a WorkScheduleDayDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                     self::str($data, 'id'),
            version:                self::str($data, 'version'),
            createdDate:            self::int($data, 'createdDate'),
            lastModifiedDate:       self::int($data, 'lastModifiedDate'),
            day:                    self::strOrNull($data, 'day'),
            startTimeInMinutes:     self::intOrNull($data, 'startTimeInMinutes'),
            endTimeInMinutes:       self::intOrNull($data, 'endTimeInMinutes'),
            breakDurationInMinutes: self::intOrNull($data, 'breakDurationInMinutes'),
            workDurationInMinutes:  self::intOrNull($data, 'workDurationInMinutes'),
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
