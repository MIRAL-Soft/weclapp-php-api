<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A message weclapp raised for the user, such as a reminder that a year was opened.
 *
 * A notification points at the record it is about through the entityName and entityId pair
 * rather than through a typed reference.
 *
 * Endpoint: /api/v2/notification
 *
 * @see \miralsoft\weclapp\api\Resource\NotificationResource
 */
final class NotificationDTO extends AbstractDTO
{
    /**
     * @param string      $id               Internal weclapp ID (readOnly).
     * @param string      $version          Optimistic locking version string (readOnly).
     * @param int         $createdDate      Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param string      $title            The headline of the message.
     * @param string|null $description      The body of the message.
     * @param string|null $entityName       Name of the entity the message is about, e.g. "financialYear".
     * @param string|null $entityId         ID of the record the message is about, within that entity.
     * @param string|null $priority         "NORMAL" or "CRITICAL".
     * @param bool        $read             Whether the user has read the message.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $title,
        public readonly ?string $description,
        public readonly ?string $entityName,
        public readonly ?string $entityId,
        public readonly ?string $priority,
        public readonly bool $read,
    ) {
    }

    /**
     * Create a NotificationDTO from a raw weclapp API response array.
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
            title:            self::str($data, 'title'),
            description:      self::strOrNull($data, 'description'),
            entityName:       self::strOrNull($data, 'entityName'),
            entityId:         self::strOrNull($data, 'entityId'),
            priority:         self::strOrNull($data, 'priority'),
            read:             self::bool($data, 'read'),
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
