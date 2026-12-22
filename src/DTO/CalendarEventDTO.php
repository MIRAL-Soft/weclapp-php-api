<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One entry in a calendar, with its attendees.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/calendarEvent
 *
 * @see \miralsoft\weclapp\api\Resource\CalendarEventResource
 */
final class CalendarEventDTO extends AbstractDTO
{
    /**
     * @param string                         $id               Internal weclapp ID (readOnly).
     * @param string                         $version          Optimistic locking version string (readOnly).
     * @param int                            $createdDate      Creation timestamp in epoch milliseconds (readOnly).
     * @param int                            $lastModifiedDate Last modification timestamp in epoch milliseconds
     *                                                         (readOnly).
     * @param bool                           $allDayEvent      All day event.
     * @param list<CalendarEventAttendeeDTO> $attendees        Attendees.
     * @param string                         $calendarId       Calendar, as the ID of a `calendar` record.
     * @param string|null                    $concerningId     Concerning, as the ID of a `party` record.
     * @param string|null                    $contactId        Contact, as the ID of a `party` record.
     * @param bool                           $deleted          Deleted (readOnly).
     * @param string|null                    $description      Description.
     * @param int                            $endDate          End date, in epoch milliseconds.
     * @param string|null                    $location         Location.
     * @param bool                           $privateEvent     Private event.
     * @param RecurringEventDTO|null         $recurringEvent   Recurring event, or null when the API sends none.
     * @param list<EntityReferenceDTO>       $references       References.
     * @param string|null                    $reminderSendType Reminder send type: "MAIL" or "NOTIFICATION".
     * @param int|null                       $reminderTime     Reminder time.
     * @param string|null                    $showAs           Show as: "BUSY", "FREE", "OUT_OF_OFFICE" or
     *                                                         "TENTATIVE".
     * @param int                            $startDate        Start date, in epoch milliseconds.
     * @param string                         $subject          Subject.
     * @param string|null                    $userId           User, as the ID of a `user` record (readOnly).
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly bool $allDayEvent,
        public readonly array $attendees,
        public readonly string $calendarId,
        public readonly ?string $concerningId,
        public readonly ?string $contactId,
        public readonly bool $deleted,
        public readonly ?string $description,
        public readonly int $endDate,
        public readonly ?string $location,
        public readonly bool $privateEvent,
        public readonly ?RecurringEventDTO $recurringEvent,
        public readonly array $references,
        public readonly ?string $reminderSendType,
        public readonly ?int $reminderTime,
        public readonly ?string $showAs,
        public readonly int $startDate,
        public readonly string $subject,
        public readonly ?string $userId,
    ) {
    }

    /**
     * Create a CalendarEventDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        $recurringEvent = isset($data['recurringEvent']) && is_array($data['recurringEvent'])
            ? RecurringEventDTO::fromArray($data['recurringEvent'])
            : null;

        return new static(
            id:               self::str($data, 'id'),
            version:          self::str($data, 'version'),
            createdDate:      self::int($data, 'createdDate'),
            lastModifiedDate: self::int($data, 'lastModifiedDate'),
            allDayEvent:      self::bool($data, 'allDayEvent'),
            attendees:        array_map(
                static fn(array $item) => CalendarEventAttendeeDTO::fromArray($item),
                self::arr($data, 'attendees'),
            ),
            calendarId:       self::str($data, 'calendarId'),
            concerningId:     self::strOrNull($data, 'concerningId'),
            contactId:        self::strOrNull($data, 'contactId'),
            deleted:          self::bool($data, 'deleted'),
            description:      self::strOrNull($data, 'description'),
            endDate:          self::int($data, 'endDate'),
            location:         self::strOrNull($data, 'location'),
            privateEvent:     self::bool($data, 'privateEvent'),
            recurringEvent:   $recurringEvent,
            references:       array_map(
                static fn(array $item) => EntityReferenceDTO::fromArray($item),
                self::arr($data, 'references'),
            ),
            reminderSendType: self::strOrNull($data, 'reminderSendType'),
            reminderTime:     self::intOrNull($data, 'reminderTime'),
            showAs:           self::strOrNull($data, 'showAs'),
            startDate:        self::int($data, 'startDate'),
            subject:          self::str($data, 'subject'),
            userId:           self::strOrNull($data, 'userId'),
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
