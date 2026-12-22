<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * The stretch of time for which an employee is governed by one working time rule.
 *
 * Read as part of an employee; the API has no endpoint of its own for it.
 *
 * @see \miralsoft\weclapp\api\DTO\EmployeeDTO
 */
final class WorkingTimeRuleAssignmentDTO extends AbstractDTO
{
    /**
     * @param string   $id                Internal weclapp ID (readOnly).
     * @param string   $version           Optimistic locking version string (readOnly).
     * @param int      $createdDate       Creation timestamp in epoch milliseconds (readOnly).
     * @param int      $lastModifiedDate  Last modification timestamp in epoch milliseconds (readOnly).
     * @param string   $workingTimeRuleId ID of the rule that applies.
     * @param int      $startDate         First day it applies, in epoch milliseconds.
     * @param int|null $endDate           Last day it applies, in epoch milliseconds, or null while it still does.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $workingTimeRuleId,
        public readonly int $startDate,
        public readonly ?int $endDate,
    ) {
    }

    /**
     * Create a WorkingTimeRuleAssignmentDTO from a raw weclapp API response array.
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
            workingTimeRuleId: self::str($data, 'workingTimeRuleId'),
            startDate:         self::int($data, 'startDate'),
            endDate:           self::intOrNull($data, 'endDate'),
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
     * Returns $startDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getStartDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['startDate' => $this->startDate], 'startDate');
    }

    /**
     * Returns $endDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getEndDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['endDate' => $this->endDate], 'endDate');
    }
}
