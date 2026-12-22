<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A task, with its assignees and what it refers to.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/task
 *
 * @see \miralsoft\weclapp\api\Resource\TaskResource
 */
final class TaskDTO extends AbstractDTO
{
    /**
     * @param string                   $id                         Internal weclapp ID (readOnly).
     * @param string                   $version                    Optimistic locking version string (readOnly).
     * @param int                      $createdDate                Creation timestamp in epoch milliseconds
     *                                                             (readOnly).
     * @param int                      $lastModifiedDate           Last modification timestamp in epoch milliseconds
     *                                                             (readOnly).
     * @param bool                     $allowOverBooking           Allow over booking.
     * @param bool                     $allowTimeBooking           Allow time booking.
     * @param string|null              $articleId                  Article, as the ID of an `article` record.
     * @param list<TaskAssigneeDTO>    $assignees                  Assignees.
     * @param bool|null                $billableStatus             Billable status (readOnly).
     * @param string|null              $calendarEventId            Calendar event, as the ID of a `calendarEvent`
     *                                                             record (readOnly).
     * @param string                   $creatorUserId              Creator user, as the ID of a `user` record
     *                                                             (readOnly).
     * @param string|null              $customerId                 Customer, as the ID of a `party` record.
     * @param int|null                 $dateFrom                   Date from, in epoch milliseconds.
     * @param int|null                 $dateTo                     Date to, in epoch milliseconds.
     * @param string|null              $description                Description, which may contain HTML.
     * @param list<EntityReferenceDTO> $entityReferences           Entity references.
     * @param string|null              $identifier                 Identifier (readOnly).
     * @param string|null              $invoicingStatus            Invoicing status: "INVOICED", "NOT_INVOICED" or
     *                                                             "PARTLY_INVOICED" (readOnly).
     * @param int|null                 $lastReminderDateForOverdue Last reminder date for overdue, in epoch
     *                                                             milliseconds (readOnly).
     * @param string|null              $orderItemId                ID of the order item.
     * @param string|null              $parentTaskId               Parent task, as the ID of a `task` record.
     * @param string|null              $performanceRecordedStatus  Performance recorded status:
     *                                                             "NOT_PERFORMANCE_RECORDABLE",
     *                                                             "ON_PERFORMANCE_RECORD", "PERFORMANCE_RECORDABLE"
     *                                                             or "PERFORMANCE_RECORDED" (readOnly).
     * @param int|null                 $plannedEffort              Planned effort.
     * @param int|null                 $positionNumber             Position number.
     * @param string|null              $previousTaskId             Previous task, as the ID of a `task` record.
     * @param string|null              $subject                    Subject.
     * @param list<array>              $taskLists                  Task lists (`taskList`), as bare id references.
     * @param TaskMailAccountDTO|null  $taskMailAccount            Task mail account, or null when the API sends none.
     * @param string|null              $taskPriority               Task priority: "HIGH", "LOW" or "MEDIUM".
     * @param string|null              $taskStatus                 Task status: "COMPLETED", "DEFERRED",
     *                                                             "IN_PROGRESS", "NOT_STARTED" or
     *                                                             "WAITING_ON_OTHERS".
     * @param list<array>              $taskTopics                 Task topics, as bare id references.
     * @param list<array>              $taskTypes                  Task types, as bare id references.
     * @param string|null              $taskVisibilityType         Task visibility type: "ORGANIZATION" or "PRIVATE".
     * @param string|null              $ticketId                   Ticket, as the ID of a `ticket` record.
     * @param string|null              $userOfLastStatusChangeId   User of last status change, as the ID of a `user`
     *                                                             record (readOnly).
     * @param list<array>              $watchers                   Watchers (`user`), as bare id references.
     * @param list<CustomAttributeDTO> $customAttributes           Custom attributes.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly bool $allowOverBooking,
        public readonly bool $allowTimeBooking,
        public readonly ?string $articleId,
        public readonly array $assignees,
        public readonly ?bool $billableStatus,
        public readonly ?string $calendarEventId,
        public readonly string $creatorUserId,
        public readonly ?string $customerId,
        public readonly ?int $dateFrom,
        public readonly ?int $dateTo,
        public readonly ?string $description,
        public readonly array $entityReferences,
        public readonly ?string $identifier,
        public readonly ?string $invoicingStatus,
        public readonly ?int $lastReminderDateForOverdue,
        public readonly ?string $orderItemId,
        public readonly ?string $parentTaskId,
        public readonly ?string $performanceRecordedStatus,
        public readonly ?int $plannedEffort,
        public readonly ?int $positionNumber,
        public readonly ?string $previousTaskId,
        public readonly ?string $subject,
        public readonly array $taskLists,
        public readonly ?TaskMailAccountDTO $taskMailAccount,
        public readonly ?string $taskPriority,
        public readonly ?string $taskStatus,
        public readonly array $taskTopics,
        public readonly array $taskTypes,
        public readonly ?string $taskVisibilityType,
        public readonly ?string $ticketId,
        public readonly ?string $userOfLastStatusChangeId,
        public readonly array $watchers,
        public readonly array $customAttributes,
    ) {
    }

    /**
     * Create a TaskDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        $taskMailAccount = isset($data['taskMailAccount']) && is_array($data['taskMailAccount'])
            ? TaskMailAccountDTO::fromArray($data['taskMailAccount'])
            : null;

        return new static(
            id:                         self::str($data, 'id'),
            version:                    self::str($data, 'version'),
            createdDate:                self::int($data, 'createdDate'),
            lastModifiedDate:           self::int($data, 'lastModifiedDate'),
            allowOverBooking:           self::bool($data, 'allowOverBooking'),
            allowTimeBooking:           self::bool($data, 'allowTimeBooking'),
            articleId:                  self::strOrNull($data, 'articleId'),
            assignees:                  array_map(
                static fn(array $item) => TaskAssigneeDTO::fromArray($item),
                self::arr($data, 'assignees'),
            ),
            billableStatus:             isset($data['billableStatus']) ? self::bool($data, 'billableStatus') : null,
            calendarEventId:            self::strOrNull($data, 'calendarEventId'),
            creatorUserId:              self::str($data, 'creatorUserId'),
            customerId:                 self::strOrNull($data, 'customerId'),
            dateFrom:                   self::intOrNull($data, 'dateFrom'),
            dateTo:                     self::intOrNull($data, 'dateTo'),
            description:                self::strOrNull($data, 'description'),
            entityReferences:           array_map(
                static fn(array $item) => EntityReferenceDTO::fromArray($item),
                self::arr($data, 'entityReferences'),
            ),
            identifier:                 self::strOrNull($data, 'identifier'),
            invoicingStatus:            self::strOrNull($data, 'invoicingStatus'),
            lastReminderDateForOverdue: self::intOrNull($data, 'lastReminderDateForOverdue'),
            orderItemId:                self::strOrNull($data, 'orderItemId'),
            parentTaskId:               self::strOrNull($data, 'parentTaskId'),
            performanceRecordedStatus:  self::strOrNull($data, 'performanceRecordedStatus'),
            plannedEffort:              self::intOrNull($data, 'plannedEffort'),
            positionNumber:             self::intOrNull($data, 'positionNumber'),
            previousTaskId:             self::strOrNull($data, 'previousTaskId'),
            subject:                    self::strOrNull($data, 'subject'),
            taskLists:                  self::arr($data, 'taskLists'),
            taskMailAccount:            $taskMailAccount,
            taskPriority:               self::strOrNull($data, 'taskPriority'),
            taskStatus:                 self::strOrNull($data, 'taskStatus'),
            taskTopics:                 self::arr($data, 'taskTopics'),
            taskTypes:                  self::arr($data, 'taskTypes'),
            taskVisibilityType:         self::strOrNull($data, 'taskVisibilityType'),
            ticketId:                   self::strOrNull($data, 'ticketId'),
            userOfLastStatusChangeId:   self::strOrNull($data, 'userOfLastStatusChangeId'),
            watchers:                   self::arr($data, 'watchers'),
            customAttributes:           array_map(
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
     * Returns $dateFrom as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getDateFrom(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['dateFrom' => $this->dateFrom], 'dateFrom');
    }

    /**
     * Returns $dateTo as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getDateTo(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['dateTo' => $this->dateTo], 'dateTo');
    }

    /**
     * Returns $lastReminderDateForOverdue as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getLastReminderDateForOverdue(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(
            ['lastReminderDateForOverdue' => $this->lastReminderDateForOverdue],
            'lastReminderDateForOverdue',
        );
    }
}
