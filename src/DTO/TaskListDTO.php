<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A named list of tasks.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/taskList
 *
 * @see \miralsoft\weclapp\api\Resource\TaskListResource
 */
final class TaskListDTO extends AbstractDTO
{
    /**
     * @param string      $id                Internal weclapp ID (readOnly).
     * @param string      $version           Optimistic locking version string (readOnly).
     * @param int         $createdDate       Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate  Last modification timestamp in epoch milliseconds (readOnly).
     * @param string      $name              Name.
     * @param string      $responsibleUserId Responsible user, as the ID of a `user` record (readOnly).
     * @param string|null $visibilityType    Visibility type: "ORGANIZATION" or "PRIVATE".
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $name,
        public readonly string $responsibleUserId,
        public readonly ?string $visibilityType,
    ) {
    }

    /**
     * Create a TaskListDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                self::str($data, 'id'),
            version:           self::str($data, 'version'),
            createdDate:       self::int($data, 'createdDate'),
            lastModifiedDate:  self::int($data, 'lastModifiedDate'),
            name:              self::str($data, 'name'),
            responsibleUserId: self::str($data, 'responsibleUserId'),
            visibilityType:    self::strOrNull($data, 'visibilityType'),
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
