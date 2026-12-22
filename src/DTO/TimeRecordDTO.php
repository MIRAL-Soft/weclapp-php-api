<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * Time booked by a user on a task, a ticket or an order.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/timeRecord
 *
 * @see \miralsoft\weclapp\api\Resource\TimeRecordResource
 */
final class TimeRecordDTO extends AbstractDTO
{
    /**
     * @param string                   $id                         Internal weclapp ID (readOnly).
     * @param string                   $version                    Optimistic locking version string (readOnly).
     * @param int                      $createdDate                Creation timestamp in epoch milliseconds
     *                                                             (readOnly).
     * @param int                      $lastModifiedDate           Last modification timestamp in epoch milliseconds
     *                                                             (readOnly).
     * @param string|null              $articleId                  Article, as the ID of an `article` record.
     * @param bool|null                $billable                   Billable (readOnly).
     * @param int                      $billableDurationSeconds    Billable duration seconds.
     * @param string|null              $billableInvoiceStatus      Billable invoice status: "INVOICED", "NOT_INVOICED"
     *                                                             or "PARTLY_INVOICED" (readOnly).
     * @param string|null              $customerId                 Customer, as the ID of a `party` record.
     * @param string|null              $description                Description.
     * @param int                      $durationSeconds            Duration seconds.
     * @param string|null              $externalConnectionSourceId ID of the external connection source (readOnly).
     * @param string|null              $hourlyRate                 Hourly rate, as a decimal string.
     * @param bool|null                $legacyTimeRecord           Legacy time record (readOnly).
     * @param string|null              $performanceRecordedStatus  Performance recorded status:
     *                                                             "NOT_PERFORMANCE_RECORDABLE",
     *                                                             "ON_PERFORMANCE_RECORD", "PERFORMANCE_RECORDABLE"
     *                                                             or "PERFORMANCE_RECORDED" (readOnly).
     * @param string|null              $placeOfServiceId           Place of service, as the ID of a configurable list
     *                                                             entry.
     * @param bool                     $printOnPerformanceRecord   Print on performance record.
     * @param string|null              $projectId                  ID of the project.
     * @param string|null              $projectTaskId              ID of the project task.
     * @param string|null              $salesInvoiceId             Sales invoice, as the ID of a `salesInvoice`
     *                                                             record.
     * @param string|null              $salesOrderId               Sales order, as the ID of a `salesOrder` record.
     * @param string|null              $salesOrderTicketId         Sales order ticket, as the ID of a `ticket` record.
     * @param string|null              $serviceQuotaId             Service quota, as the ID of a `serviceQuota`
     *                                                             record.
     * @param int                      $startDate                  Start date, in epoch milliseconds.
     * @param string|null              $taskId                     Task, as the ID of a `task` record.
     * @param string|null              $ticketId                   Ticket, as the ID of a `ticket` record.
     * @param string|null              $timeRecordSource           Time record source: "TEAMVIEWER" (readOnly).
     * @param string                   $userId                     User, as the ID of a `user` record.
     * @param list<CustomAttributeDTO> $customAttributes           Custom attributes.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $articleId,
        public readonly ?bool $billable,
        public readonly int $billableDurationSeconds,
        public readonly ?string $billableInvoiceStatus,
        public readonly ?string $customerId,
        public readonly ?string $description,
        public readonly int $durationSeconds,
        public readonly ?string $externalConnectionSourceId,
        public readonly ?string $hourlyRate,
        public readonly ?bool $legacyTimeRecord,
        public readonly ?string $performanceRecordedStatus,
        public readonly ?string $placeOfServiceId,
        public readonly bool $printOnPerformanceRecord,
        public readonly ?string $projectId,
        public readonly ?string $projectTaskId,
        public readonly ?string $salesInvoiceId,
        public readonly ?string $salesOrderId,
        public readonly ?string $salesOrderTicketId,
        public readonly ?string $serviceQuotaId,
        public readonly int $startDate,
        public readonly ?string $taskId,
        public readonly ?string $ticketId,
        public readonly ?string $timeRecordSource,
        public readonly string $userId,
        public readonly array $customAttributes,
    ) {
    }

    /**
     * Create a TimeRecordDTO from a raw weclapp API response array.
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
            articleId:                  self::strOrNull($data, 'articleId'),
            billable:                   isset($data['billable']) ? self::bool($data, 'billable') : null,
            billableDurationSeconds:    self::int($data, 'billableDurationSeconds'),
            billableInvoiceStatus:      self::strOrNull($data, 'billableInvoiceStatus'),
            customerId:                 self::strOrNull($data, 'customerId'),
            description:                self::strOrNull($data, 'description'),
            durationSeconds:            self::int($data, 'durationSeconds'),
            externalConnectionSourceId: self::strOrNull($data, 'externalConnectionSourceId'),
            hourlyRate:                 self::strOrNull($data, 'hourlyRate'),
            legacyTimeRecord:           isset($data['legacyTimeRecord']) ? self::bool($data, 'legacyTimeRecord') : null,
            performanceRecordedStatus:  self::strOrNull($data, 'performanceRecordedStatus'),
            placeOfServiceId:           self::strOrNull($data, 'placeOfServiceId'),
            printOnPerformanceRecord:   self::bool($data, 'printOnPerformanceRecord'),
            projectId:                  self::strOrNull($data, 'projectId'),
            projectTaskId:              self::strOrNull($data, 'projectTaskId'),
            salesInvoiceId:             self::strOrNull($data, 'salesInvoiceId'),
            salesOrderId:               self::strOrNull($data, 'salesOrderId'),
            salesOrderTicketId:         self::strOrNull($data, 'salesOrderTicketId'),
            serviceQuotaId:             self::strOrNull($data, 'serviceQuotaId'),
            startDate:                  self::int($data, 'startDate'),
            taskId:                     self::strOrNull($data, 'taskId'),
            ticketId:                   self::strOrNull($data, 'ticketId'),
            timeRecordSource:           self::strOrNull($data, 'timeRecordSource'),
            userId:                     self::str($data, 'userId'),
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
     * Returns $startDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getStartDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['startDate' => $this->startDate], 'startDate');
    }
}
