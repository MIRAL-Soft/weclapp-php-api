<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One user's membership of a ticket pooling group.
 *
 * Read as part of a ticket pooling group; the API has no endpoint of its own for it.
 *
 * @see \miralsoft\weclapp\api\DTO\TicketPoolingGroupDTO
 */
final class TicketPoolingGroupMemberDTO extends AbstractDTO
{
    /**
     * @param string $id                   Internal weclapp ID (readOnly).
     * @param string $version              Optimistic locking version string (readOnly).
     * @param int    $createdDate          Creation timestamp in epoch milliseconds (readOnly).
     * @param int    $lastModifiedDate     Last modification timestamp in epoch milliseconds (readOnly).
     * @param string $ticketPoolingGroupId ID of the group the membership belongs to.
     * @param string $userId               ID of the user who is a member.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $ticketPoolingGroupId,
        public readonly string $userId,
    ) {
    }

    /**
     * Create a TicketPoolingGroupMemberDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                   self::str($data, 'id'),
            version:              self::str($data, 'version'),
            createdDate:          self::int($data, 'createdDate'),
            lastModifiedDate:     self::int($data, 'lastModifiedDate'),
            ticketPoolingGroupId: self::str($data, 'ticketPoolingGroupId'),
            userId:               self::str($data, 'userId'),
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
