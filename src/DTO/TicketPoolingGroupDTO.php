<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A group of users who share the tickets of certain categories between them.
 *
 * Endpoint: /api/v2/ticketPoolingGroup
 *
 * @see \miralsoft\weclapp\api\Resource\TicketPoolingGroupResource
 * @see \miralsoft\weclapp\api\DTO\TicketPoolingGroupMemberDTO
 * @see \miralsoft\weclapp\api\DTO\TicketDTO
 */
final class TicketPoolingGroupDTO extends AbstractDTO
{
    /**
     * @param string                            $id                        Internal weclapp ID (readOnly).
     * @param string                            $version                   Optimistic locking version string (readOnly).
     * @param int                               $createdDate               Creation timestamp in epoch milliseconds
     *                                                                     (readOnly).
     * @param int                               $lastModifiedDate          Last modification timestamp in epoch
     *                                                                     milliseconds (readOnly).
     * @param string                            $name                      The group as it is shown.
     * @param string|null                       $description               What the group is for.
     * @param list<array>                       $ticketCategories          The categories the group covers, as weclapp
     *                                                                     returns them: bare id references.
     * @param list<TicketPoolingGroupMemberDTO> $ticketPoolingGroupMembers The memberships of the group, in the order
     *                                                                     the API returns them.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $name,
        public readonly ?string $description,
        public readonly array $ticketCategories,
        public readonly array $ticketPoolingGroupMembers,
    ) {
    }

    /**
     * Create a TicketPoolingGroupDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                        self::str($data, 'id'),
            version:                   self::str($data, 'version'),
            createdDate:               self::int($data, 'createdDate'),
            lastModifiedDate:          self::int($data, 'lastModifiedDate'),
            name:                      self::str($data, 'name'),
            description:               self::strOrNull($data, 'description'),
            ticketCategories:          self::arr($data, 'ticketCategories'),
            ticketPoolingGroupMembers: array_map(
                static fn(array $item) => TicketPoolingGroupMemberDTO::fromArray($item),
                self::arr($data, 'ticketPoolingGroupMembers'),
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
}
