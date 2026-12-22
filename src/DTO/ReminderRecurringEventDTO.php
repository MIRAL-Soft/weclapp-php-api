<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * The repeat pattern of a reminder that comes back on a schedule.
 *
 * Read as part of a reminder; the API has no endpoint of its own for it, and unlike almost
 * every other object in this library it carries no ID and no timestamps.
 *
 * @see \miralsoft\weclapp\api\DTO\ReminderDTO
 */
final class ReminderRecurringEventDTO extends AbstractDTO
{
    /**
     * @param string|null $eventType            "DAILY", "WEEKLY", "MONTHLY" or "YEARLY".
     * @param int|null    $eventInterval        How many of those units pass between occurrences.
     * @param int|null    $eventOccurrenceCount How many times the reminder repeats, when it is limited by a count.
     * @param int|null    $endsOnDate           When the repetition stops, in epoch milliseconds.
     * @param string|null $repeatOn             Which days or dates within the unit the reminder falls on, as weclapp
     *                                          encodes it.
     */
    public function __construct(
        public readonly ?string $eventType,
        public readonly ?int $eventInterval,
        public readonly ?int $eventOccurrenceCount,
        public readonly ?int $endsOnDate,
        public readonly ?string $repeatOn,
    ) {
    }

    /**
     * Create a ReminderRecurringEventDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            eventType:            self::strOrNull($data, 'eventType'),
            eventInterval:        self::intOrNull($data, 'eventInterval'),
            eventOccurrenceCount: self::intOrNull($data, 'eventOccurrenceCount'),
            endsOnDate:           self::intOrNull($data, 'endsOnDate'),
            repeatOn:             self::strOrNull($data, 'repeatOn'),
        );
    }

    /**
     * Returns $endsOnDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getEndsOnDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['endsOnDate' => $this->endsOnDate], 'endsOnDate');
    }
}
