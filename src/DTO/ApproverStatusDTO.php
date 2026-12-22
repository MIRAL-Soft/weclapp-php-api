<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One `approverStatus`, read as part of an `approval`.
 *
 * Mapped from the specification alone: the reference tenant holds no record that carries one.
 *
 * @see \miralsoft\weclapp\api\DTO\ApprovalDTO
 */
final class ApproverStatusDTO extends AbstractDTO
{
    /**
     * @param string      $id               Internal weclapp ID (readOnly).
     * @param string      $version          Optimistic locking version string (readOnly).
     * @param int         $createdDate      Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param string|null $groupId          Group, as the ID of an `approvalGroup` record.
     * @param string|null $personId         Person, as the ID of a `user` record.
     * @param int|null    $positionNumber   Position number.
     * @param string|null $status           Status: "APPROVED", "OPEN" or "REJECTED" (readOnly).
     * @param string|null $userId           User, as the ID of a `user` record (readOnly).
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $groupId,
        public readonly ?string $personId,
        public readonly ?int $positionNumber,
        public readonly ?string $status,
        public readonly ?string $userId,
    ) {
    }

    /**
     * Create a ApproverStatusDTO from a raw weclapp API response array.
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
            groupId:          self::strOrNull($data, 'groupId'),
            personId:         self::strOrNull($data, 'personId'),
            positionNumber:   self::intOrNull($data, 'positionNumber'),
            status:           self::strOrNull($data, 'status'),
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
}
