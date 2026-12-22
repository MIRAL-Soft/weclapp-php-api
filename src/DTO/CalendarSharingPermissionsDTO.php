<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One `calendarSharingPermissions`, read as part of a `calendar`.
 *
 * Mapped from the specification alone: the reference tenant holds no record that carries one.
 *
 * @see \miralsoft\weclapp\api\DTO\CalendarDTO
 */
final class CalendarSharingPermissionsDTO extends AbstractDTO
{
    /**
     * @param string      $id               Internal weclapp ID (readOnly).
     * @param string      $version          Optimistic locking version string (readOnly).
     * @param int         $createdDate      Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param string|null $permissionType   Permission type: "ADMIN", "READ" or "READ_WRITE".
     * @param string      $userId           User, as the ID of a `user` record (readOnly).
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $permissionType,
        public readonly string $userId,
    ) {
    }

    /**
     * Create a CalendarSharingPermissionsDTO from a raw weclapp API response array.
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
            permissionType:   self::strOrNull($data, 'permissionType'),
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
