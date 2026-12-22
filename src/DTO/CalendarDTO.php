<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A calendar and who it is shared with.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/calendar
 *
 * @see \miralsoft\weclapp\api\Resource\CalendarResource
 */
final class CalendarDTO extends AbstractDTO
{
    /**
     * @param string $id Internal weclapp ID (readOnly).
     * @param string $version Optimistic locking version string (readOnly).
     * @param int $createdDate Creation timestamp in epoch milliseconds (readOnly).
     * @param int $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param string|null $caldavAccountId ID of the caldav account (readOnly).
     * @param string $calendarColor Calendar color.
     * @param string|null $calendarKey Calendar key.
     * @param list<CalendarSharingPermissionsDTO> $calendarSharingPermissions Calendar sharing permissions.
     * @param string|null $lastEventsSyncToken Last events sync token.
     * @param string|null $mailAccountId ID of the mail account (readOnly).
     * @param string $name Name.
     * @param string $ownerId Owner, as the ID of a `user` record (readOnly).
     * @param bool $sharePrivateEvents Share private events.
     * @param bool $synchronize Synchronize.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $caldavAccountId,
        public readonly string $calendarColor,
        public readonly ?string $calendarKey,
        public readonly array $calendarSharingPermissions,
        public readonly ?string $lastEventsSyncToken,
        public readonly ?string $mailAccountId,
        public readonly string $name,
        public readonly string $ownerId,
        public readonly bool $sharePrivateEvents,
        public readonly bool $synchronize,
    ) {
    }

    /**
     * Create a CalendarDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                         self::str($data, 'id'),
            version:                    self::str($data, 'version'),
            createdDate:                self::int($data, 'createdDate'),
            lastModifiedDate:           self::int($data, 'lastModifiedDate'),
            caldavAccountId:            self::strOrNull($data, 'caldavAccountId'),
            calendarColor:              self::str($data, 'calendarColor'),
            calendarKey:                self::strOrNull($data, 'calendarKey'),
            calendarSharingPermissions: array_map(
                static fn(array $item) => CalendarSharingPermissionsDTO::fromArray($item),
                self::arr($data, 'calendarSharingPermissions'),
            ),
            lastEventsSyncToken:        self::strOrNull($data, 'lastEventsSyncToken'),
            mailAccountId:              self::strOrNull($data, 'mailAccountId'),
            name:                       self::str($data, 'name'),
            ownerId:                    self::str($data, 'ownerId'),
            sharePrivateEvents:         self::bool($data, 'sharePrivateEvents'),
            synchronize:                self::bool($data, 'synchronize'),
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
