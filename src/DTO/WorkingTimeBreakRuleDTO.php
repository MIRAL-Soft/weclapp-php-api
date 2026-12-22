<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One `workingTimeBreakRule`, read as part of a `workingTimeRule`.
 *
 * Mapped from the specification alone: the reference tenant holds no record that carries one.
 *
 * @see \miralsoft\weclapp\api\DTO\WorkingTimeRuleDTO
 */
final class WorkingTimeBreakRuleDTO extends AbstractDTO
{
    /**
     * @param string   $id                             Internal weclapp ID (readOnly).
     * @param string   $version                        Optimistic locking version string (readOnly).
     * @param int      $createdDate                    Creation timestamp in epoch milliseconds (readOnly).
     * @param int      $lastModifiedDate               Last modification timestamp in epoch milliseconds (readOnly).
     * @param int|null $requiredBreakDurationInMinutes Required break duration in minutes.
     * @param int|null $workDurationInMinutes          Work duration in minutes.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?int $requiredBreakDurationInMinutes,
        public readonly ?int $workDurationInMinutes,
    ) {
    }

    /**
     * Create a WorkingTimeBreakRuleDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                             self::str($data, 'id'),
            version:                        self::str($data, 'version'),
            createdDate:                    self::int($data, 'createdDate'),
            lastModifiedDate:               self::int($data, 'lastModifiedDate'),
            requiredBreakDurationInMinutes: self::intOrNull($data, 'requiredBreakDurationInMinutes'),
            workDurationInMinutes:          self::intOrNull($data, 'workDurationInMinutes'),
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
