<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One `recurringEvent`, read as part of a `calendarEvent`.
 *
 * Mapped from the specification alone: the reference tenant holds no record that carries one.
 *
 * @see \miralsoft\weclapp\api\DTO\CalendarEventDTO
 */
final class RecurringEventDTO extends AbstractDTO
{
    /**
     * @param string      $id                   Internal weclapp ID (readOnly).
     * @param string      $version              Optimistic locking version string (readOnly).
     * @param int         $createdDate          Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate     Last modification timestamp in epoch milliseconds (readOnly).
     * @param int|null    $endsOn               Ends on, in epoch milliseconds.
     * @param int|null    $eventInterval        Event interval.
     * @param int|null    $eventOccurrenceCount Event occurrence count.
     * @param string|null $eventType            Event type: "DAILY", "MONTHLY", "WEEKLY" or "YEARLY".
     * @param string|null $repeatOn             Repeat on.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?int $endsOn,
        public readonly ?int $eventInterval,
        public readonly ?int $eventOccurrenceCount,
        public readonly ?string $eventType,
        public readonly ?string $repeatOn,
    ) {
    }

    /**
     * Create a RecurringEventDTO from a raw weclapp API response array.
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
            endsOn:               self::intOrNull($data, 'endsOn'),
            eventInterval:        self::intOrNull($data, 'eventInterval'),
            eventOccurrenceCount: self::intOrNull($data, 'eventOccurrenceCount'),
            eventType:            self::strOrNull($data, 'eventType'),
            repeatOn:             self::strOrNull($data, 'repeatOn'),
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
     * Returns $endsOn as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getEndsOn(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['endsOn' => $this->endsOn], 'endsOn');
    }
}
