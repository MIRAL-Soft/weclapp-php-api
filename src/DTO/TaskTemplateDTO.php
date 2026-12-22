<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A template tasks are created from.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/taskTemplate
 *
 * @see \miralsoft\weclapp\api\Resource\TaskTemplateResource
 */
final class TaskTemplateDTO extends AbstractDTO
{
    /**
     * @param string                        $id                   Internal weclapp ID (readOnly).
     * @param string                        $version              Optimistic locking version string (readOnly).
     * @param int                           $createdDate          Creation timestamp in epoch milliseconds (readOnly).
     * @param int                           $lastModifiedDate     Last modification timestamp in epoch milliseconds
     *                                                            (readOnly).
     * @param string|null                   $articleId            Article, as the ID of an `article` record.
     * @param list<TaskTemplateAssigneeDTO> $assignees            Assignees.
     * @param string                        $creatorUserId        Creator user, as the ID of a `user` record
     *                                                            (readOnly).
     * @param string|null                   $description          Description, which may contain HTML.
     * @param list<EntityReferenceDTO>      $entityReferences     Entity references.
     * @param string|null                   $name                 Name.
     * @param string|null                   $parentTaskTemplateId Parent task template, as the ID of a `taskTemplate`
     *                                                            record.
     * @param int|null                      $plannedEffort        Planned effort.
     * @param int|null                      $positionNumber       Position number.
     * @param string|null                   $subject              Subject.
     * @param string|null                   $taskPriority         Task priority: "HIGH", "LOW" or "MEDIUM".
     * @param list<array>                   $taskTopics           Task topics, as bare id references.
     * @param list<array>                   $taskTypes            Task types, as bare id references.
     * @param string|null                   $taskVisibilityType   Task visibility type: "ORGANIZATION" or "PRIVATE".
     * @param list<array>                   $watchers             Watchers (`user`), as bare id references.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $articleId,
        public readonly array $assignees,
        public readonly string $creatorUserId,
        public readonly ?string $description,
        public readonly array $entityReferences,
        public readonly ?string $name,
        public readonly ?string $parentTaskTemplateId,
        public readonly ?int $plannedEffort,
        public readonly ?int $positionNumber,
        public readonly ?string $subject,
        public readonly ?string $taskPriority,
        public readonly array $taskTopics,
        public readonly array $taskTypes,
        public readonly ?string $taskVisibilityType,
        public readonly array $watchers,
    ) {
    }

    /**
     * Create a TaskTemplateDTO from a raw weclapp API response array.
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
            articleId:            self::strOrNull($data, 'articleId'),
            assignees:            array_map(
                static fn(array $item) => TaskTemplateAssigneeDTO::fromArray($item),
                self::arr($data, 'assignees'),
            ),
            creatorUserId:        self::str($data, 'creatorUserId'),
            description:          self::strOrNull($data, 'description'),
            entityReferences:     array_map(
                static fn(array $item) => EntityReferenceDTO::fromArray($item),
                self::arr($data, 'entityReferences'),
            ),
            name:                 self::strOrNull($data, 'name'),
            parentTaskTemplateId: self::strOrNull($data, 'parentTaskTemplateId'),
            plannedEffort:        self::intOrNull($data, 'plannedEffort'),
            positionNumber:       self::intOrNull($data, 'positionNumber'),
            subject:              self::strOrNull($data, 'subject'),
            taskPriority:         self::strOrNull($data, 'taskPriority'),
            taskTopics:           self::arr($data, 'taskTopics'),
            taskTypes:            self::arr($data, 'taskTypes'),
            taskVisibilityType:   self::strOrNull($data, 'taskVisibilityType'),
            watchers:             self::arr($data, 'watchers'),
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
