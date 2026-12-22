<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * What the status page of a project order shows.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/projectOrderStatusPage
 *
 * @see \miralsoft\weclapp\api\Resource\ProjectOrderStatusPageResource
 */
final class ProjectOrderStatusPageDTO extends AbstractDTO
{
    /**
     * @param string      $id                     Internal weclapp ID (readOnly).
     * @param string      $version                Optimistic locking version string (readOnly).
     * @param int         $createdDate            Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate       Last modification timestamp in epoch milliseconds (readOnly).
     * @param bool        $commentsVisible        Comments visible.
     * @param bool        $createComments         Create comments.
     * @param bool        $displayAllTeamMembers  Display all team members.
     * @param bool        $documentsVisible       Documents visible.
     * @param bool        $mainTasksVisible       Main tasks visible.
     * @param string|null $name                   Name.
     * @param string|null $plannedWorkVisibility  Planned work visibility: "ALL", "NO" or "ONLY_EFFORT_BASED".
     * @param string      $projectOrderId         Project order, as the ID of a `salesOrder` record.
     * @param string|null $projectStatusPageUrl   Project status page URL.
     * @param string|null $realizedWorkVisibility Realized work visibility: "ALL", "NO", "ONLY_EFFORT_BASED_ALL_WORK"
     *                                            or "ONLY_EFFORT_BASED_BILLABLE_WORK".
     * @param bool        $subTasksVisible        Sub tasks visible.
     * @param bool        $ticketsVisible         Tickets visible.
     * @param bool        $uploadDocument         Upload document.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly bool $commentsVisible,
        public readonly bool $createComments,
        public readonly bool $displayAllTeamMembers,
        public readonly bool $documentsVisible,
        public readonly bool $mainTasksVisible,
        public readonly ?string $name,
        public readonly ?string $plannedWorkVisibility,
        public readonly string $projectOrderId,
        public readonly ?string $projectStatusPageUrl,
        public readonly ?string $realizedWorkVisibility,
        public readonly bool $subTasksVisible,
        public readonly bool $ticketsVisible,
        public readonly bool $uploadDocument,
    ) {
    }

    /**
     * Create a ProjectOrderStatusPageDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                     self::str($data, 'id'),
            version:                self::str($data, 'version'),
            createdDate:            self::int($data, 'createdDate'),
            lastModifiedDate:       self::int($data, 'lastModifiedDate'),
            commentsVisible:        self::bool($data, 'commentsVisible'),
            createComments:         self::bool($data, 'createComments'),
            displayAllTeamMembers:  self::bool($data, 'displayAllTeamMembers'),
            documentsVisible:       self::bool($data, 'documentsVisible'),
            mainTasksVisible:       self::bool($data, 'mainTasksVisible'),
            name:                   self::strOrNull($data, 'name'),
            plannedWorkVisibility:  self::strOrNull($data, 'plannedWorkVisibility'),
            projectOrderId:         self::str($data, 'projectOrderId'),
            projectStatusPageUrl:   self::strOrNull($data, 'projectStatusPageUrl'),
            realizedWorkVisibility: self::strOrNull($data, 'realizedWorkVisibility'),
            subTasksVisible:        self::bool($data, 'subTasksVisible'),
            ticketsVisible:         self::bool($data, 'ticketsVisible'),
            uploadDocument:         self::bool($data, 'uploadDocument'),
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
