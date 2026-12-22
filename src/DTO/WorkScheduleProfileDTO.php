<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A weekly pattern of working hours, used for staff and for service level agreements.
 *
 * Endpoint: /api/v2/workScheduleProfile
 *
 * @see \miralsoft\weclapp\api\Resource\WorkScheduleProfileResource
 * @see \miralsoft\weclapp\api\DTO\WorkScheduleDayDTO
 */
final class WorkScheduleProfileDTO extends AbstractDTO
{
    /**
     * @param string                   $id                          Internal weclapp ID (readOnly).
     * @param string                   $version                     Optimistic locking version string (readOnly).
     * @param int                      $createdDate                 Creation timestamp in epoch milliseconds (readOnly).
     * @param int                      $lastModifiedDate            Last modification timestamp in epoch milliseconds
     *                                                              (readOnly).
     * @param string                   $name                        The profile as it is shown.
     * @param string|null              $description                 What the profile is for.
     * @param string|null              $type                        "USER", "TICKET_SERVICE_LEVEL_AGREEMENT" or
     *                                                              "TICKET_ASSIGNMENT_RULE".
     * @param int|null                 $weeklyWorkDays              How many days of the week are worked.
     * @param int|null                 $weeklyWorkDurationInMinutes Working time of the whole week, in minutes.
     * @param list<WorkScheduleDayDTO> $workScheduleDays            The days the profile is made of, in the order the
     *                                                              API returns them.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $name,
        public readonly ?string $description,
        public readonly ?string $type,
        public readonly ?int $weeklyWorkDays,
        public readonly ?int $weeklyWorkDurationInMinutes,
        public readonly array $workScheduleDays,
    ) {
    }

    /**
     * Create a WorkScheduleProfileDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                          self::str($data, 'id'),
            version:                     self::str($data, 'version'),
            createdDate:                 self::int($data, 'createdDate'),
            lastModifiedDate:            self::int($data, 'lastModifiedDate'),
            name:                        self::str($data, 'name'),
            description:                 self::strOrNull($data, 'description'),
            type:                        self::strOrNull($data, 'type'),
            weeklyWorkDays:              self::intOrNull($data, 'weeklyWorkDays'),
            weeklyWorkDurationInMinutes: self::intOrNull($data, 'weeklyWorkDurationInMinutes'),
            workScheduleDays:            array_map(
                static fn(array $item) => WorkScheduleDayDTO::fromArray($item),
                self::arr($data, 'workScheduleDays'),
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
