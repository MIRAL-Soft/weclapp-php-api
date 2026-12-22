<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A note weclapp brings back to a user at a chosen time, optionally on a repeat.
 *
 * Like a notification, a reminder points at the record it is about through the entityName and
 * entityId pair. Unlike a notification, that pair cannot be filtered on: the API rejects a
 * filter on entityName with HTTP 400.
 *
 * Endpoint: /api/v2/reminder
 *
 * @see \miralsoft\weclapp\api\Resource\ReminderResource
 * @see \miralsoft\weclapp\api\DTO\ReminderRecurringEventDTO
 */
final class ReminderDTO extends AbstractDTO
{
    /**
     * @param string                         $id                   Internal weclapp ID (readOnly).
     * @param string                         $version              Optimistic locking version string (readOnly).
     * @param int                            $createdDate          Creation timestamp in epoch milliseconds (readOnly).
     * @param int                            $lastModifiedDate     Last modification timestamp in epoch milliseconds
     *                                                             (readOnly).
     * @param string                         $subject              The headline of the reminder.
     * @param string|null                    $message              The body of the reminder, which may contain HTML.
     * @param string                         $userId               ID of the user the reminder belongs to (readOnly).
     * @param string|null                    $entityName           Name of the entity the reminder is about, e.g.
     *                                                             "recurringInvoice".
     * @param string|null                    $entityId             ID of the record the reminder is about, within that
     *                                                             entity.
     * @param string|null                    $sendType             "MAIL" or "NOTIFICATION".
     * @param int|null                       $reminderDate         When the reminder is due, in epoch milliseconds.
     * @param int|null                       $lastReminderSentDate When it was last sent, in epoch milliseconds
     *                                                             (readOnly).
     * @param string|null                    $ccMail               Address that receives a copy when the reminder is
     *                                                             mailed.
     * @param list<array>                    $additionalRecipients Further users who receive it, as weclapp returns
     *                                                             them: bare id references.
     * @param ReminderRecurringEventDTO|null $recurringEvent       The repeat pattern, or null for a reminder that fires
     *                                                             once.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $subject,
        public readonly ?string $message,
        public readonly string $userId,
        public readonly ?string $entityName,
        public readonly ?string $entityId,
        public readonly ?string $sendType,
        public readonly ?int $reminderDate,
        public readonly ?int $lastReminderSentDate,
        public readonly ?string $ccMail,
        public readonly array $additionalRecipients,
        public readonly ?ReminderRecurringEventDTO $recurringEvent,
    ) {
    }

    /**
     * Create a ReminderDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        $recurringEvent = isset($data['recurringEvent']) && is_array($data['recurringEvent'])
            ? ReminderRecurringEventDTO::fromArray($data['recurringEvent'])
            : null;

        return new static(
            id:                   self::str($data, 'id'),
            version:              self::str($data, 'version'),
            createdDate:          self::int($data, 'createdDate'),
            lastModifiedDate:     self::int($data, 'lastModifiedDate'),
            subject:              self::str($data, 'subject'),
            message:              self::strOrNull($data, 'message'),
            userId:               self::str($data, 'userId'),
            entityName:           self::strOrNull($data, 'entityName'),
            entityId:             self::strOrNull($data, 'entityId'),
            sendType:             self::strOrNull($data, 'sendType'),
            reminderDate:         self::intOrNull($data, 'reminderDate'),
            lastReminderSentDate: self::intOrNull($data, 'lastReminderSentDate'),
            ccMail:               self::strOrNull($data, 'ccMail'),
            additionalRecipients: self::arr($data, 'additionalRecipients'),
            recurringEvent:       $recurringEvent,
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
     * Returns $reminderDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getReminderDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['reminderDate' => $this->reminderDate], 'reminderDate');
    }

    /**
     * Returns $lastReminderSentDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getLastReminderSentDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['lastReminderSentDate' => $this->lastReminderSentDate], 'lastReminderSentDate');
    }
}
