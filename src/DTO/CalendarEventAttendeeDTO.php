<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One `calendarEventAttendee`, read as part of a `calendarEvent`.
 *
 * Mapped from the specification alone: the reference tenant holds no record that carries one.
 *
 * @see \miralsoft\weclapp\api\DTO\CalendarEventDTO
 */
final class CalendarEventAttendeeDTO extends AbstractDTO
{
    /**
     * @param string      $id               Internal weclapp ID (readOnly).
     * @param string      $version          Optimistic locking version string (readOnly).
     * @param int         $createdDate      Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param string|null $attendeeStatus   Attendee status: "ACCEPT", "CANCEL", "DECLINE", "INVITATION", "TENTATIVE"
     *                                      or "UNDEFINED".
     * @param string      $calendarEventId  Calendar event, as the ID of a `calendarEvent` record (readOnly).
     * @param string|null $eventPermission  Event permission: "CAN_MODIFY_EVERYTHING",
     *                                      "CAN_MODIFY_EVERYTHING_BUT_NOT_PARTICIPIENT_LIST",
     *                                      "CAN_MODIFY_ONLY_PARTICIPIENT_LIST" or "CAN_NOT_MODIFY_ANYTHING".
     * @param string      $userId           User, as the ID of a `user` record.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $attendeeStatus,
        public readonly string $calendarEventId,
        public readonly ?string $eventPermission,
        public readonly string $userId,
    ) {
    }

    /**
     * Create a CalendarEventAttendeeDTO from a raw weclapp API response array.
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
            attendeeStatus:   self::strOrNull($data, 'attendeeStatus'),
            calendarEventId:  self::str($data, 'calendarEventId'),
            eventPermission:  self::strOrNull($data, 'eventPermission'),
            userId:           self::str($data, 'userId'),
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
