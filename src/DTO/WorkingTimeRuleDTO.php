<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A rule limiting working time, with the breaks it requires.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/workingTimeRule
 *
 * @see \miralsoft\weclapp\api\Resource\WorkingTimeRuleResource
 */
final class WorkingTimeRuleDTO extends AbstractDTO
{
    /**
     * @param string $id Internal weclapp ID (readOnly).
     * @param string $version Optimistic locking version string (readOnly).
     * @param int $createdDate Creation timestamp in epoch milliseconds (readOnly).
     * @param int $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param int|null $maxDailyWorkDurationInMinutes Max daily work duration in minutes.
     * @param int|null $maxMonthlyWorkDurationOvertimeInMinutes Max monthly work duration overtime in minutes.
     * @param string $name Name.
     * @param list<WorkingTimeBreakRuleDTO> $workingTimeBreakRules Working time break rules.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?int $maxDailyWorkDurationInMinutes,
        public readonly ?int $maxMonthlyWorkDurationOvertimeInMinutes,
        public readonly string $name,
        public readonly array $workingTimeBreakRules,
    ) {
    }

    /**
     * Create a WorkingTimeRuleDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                                      self::str($data, 'id'),
            version:                                 self::str($data, 'version'),
            createdDate:                             self::int($data, 'createdDate'),
            lastModifiedDate:                        self::int($data, 'lastModifiedDate'),
            maxDailyWorkDurationInMinutes:           self::intOrNull($data, 'maxDailyWorkDurationInMinutes'),
            maxMonthlyWorkDurationOvertimeInMinutes: self::intOrNull($data, 'maxMonthlyWorkDurationOvertimeInMinutes'),
            name:                                    self::str($data, 'name'),
            workingTimeBreakRules:                   array_map(
                static fn(array $item) => WorkingTimeBreakRuleDTO::fromArray($item),
                self::arr($data, 'workingTimeBreakRules'),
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
