<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A logged contact with a party, such as a call or a letter.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/crmEvent
 *
 * @see \miralsoft\weclapp\api\Resource\CrmEventResource
 */
final class CrmEventDTO extends AbstractDTO
{
    /**
     * @param string                   $id               Internal weclapp ID (readOnly).
     * @param string                   $version          Optimistic locking version string (readOnly).
     * @param int                      $createdDate      Creation timestamp in epoch milliseconds (readOnly).
     * @param int                      $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param string|null              $calendarEventId  Calendar event, as the ID of a `calendarEvent` record
     *                                                   (readOnly).
     * @param string|null              $callCategoryId   Call category, as the ID of a configurable list entry.
     * @param string|null              $contactId        Contact, as the ID of a `party` record.
     * @param string                   $creatorUserId    Creator user, as the ID of a `user` record (readOnly).
     * @param string|null              $description      Description, which may contain HTML.
     * @param int|null                 $endDate          End date, in epoch milliseconds.
     * @param string|null              $eventCategoryId  Event category, as the ID of a configurable list entry.
     * @param string|null              $location         Location.
     * @param string|null              $opportunityId    Opportunity, as the ID of an `opportunity` record.
     * @param string                   $partyId          Party, as the ID of a `party` record.
     * @param int|null                 $startDate        Start date, in epoch milliseconds.
     * @param string                   $subject          Subject.
     * @param list<string>             $tags             Tags.
     * @param string|null              $type             Type: "GENERAL", "INCOMING_CALL", "LETTER" or
     *                                                   "OUTGOING_CALL".
     * @param list<CustomAttributeDTO> $customAttributes Custom attributes.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $calendarEventId,
        public readonly ?string $callCategoryId,
        public readonly ?string $contactId,
        public readonly string $creatorUserId,
        public readonly ?string $description,
        public readonly ?int $endDate,
        public readonly ?string $eventCategoryId,
        public readonly ?string $location,
        public readonly ?string $opportunityId,
        public readonly string $partyId,
        public readonly ?int $startDate,
        public readonly string $subject,
        public readonly array $tags,
        public readonly ?string $type,
        public readonly array $customAttributes,
    ) {
    }

    /**
     * Create a CrmEventDTO from a raw weclapp API response array.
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
            calendarEventId:  self::strOrNull($data, 'calendarEventId'),
            callCategoryId:   self::strOrNull($data, 'callCategoryId'),
            contactId:        self::strOrNull($data, 'contactId'),
            creatorUserId:    self::str($data, 'creatorUserId'),
            description:      self::strOrNull($data, 'description'),
            endDate:          self::intOrNull($data, 'endDate'),
            eventCategoryId:  self::strOrNull($data, 'eventCategoryId'),
            location:         self::strOrNull($data, 'location'),
            opportunityId:    self::strOrNull($data, 'opportunityId'),
            partyId:          self::str($data, 'partyId'),
            startDate:        self::intOrNull($data, 'startDate'),
            subject:          self::str($data, 'subject'),
            tags:             self::arr($data, 'tags'),
            type:             self::strOrNull($data, 'type'),
            customAttributes: array_map(
                static fn(array $item) => CustomAttributeDTO::fromArray($item),
                self::arr($data, 'customAttributes'),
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
