<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One approval process on one record, with the state of each approver.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/approval
 *
 * @see \miralsoft\weclapp\api\Resource\ApprovalResource
 */
final class ApprovalDTO extends AbstractDTO
{
    /**
     * @param string                  $id                      Internal weclapp ID (readOnly).
     * @param string                  $version                 Optimistic locking version string (readOnly).
     * @param int                     $createdDate             Creation timestamp in epoch milliseconds (readOnly).
     * @param int                     $lastModifiedDate        Last modification timestamp in epoch milliseconds
     *                                                         (readOnly).
     * @param bool                    $active                  Active (readOnly).
     * @param list<ApproverStatusDTO> $approverStatuses        Approver statuses (readOnly).
     * @param string|null             $currentApproverStatusId ID of the current approver status (readOnly).
     * @param string|null             $currentStatusType       Current status type: "APPROVED", "OPEN" or "REJECTED"
     *                                                         (readOnly).
     * @param string                  $entityId                ID of the entity (readOnly).
     * @param string                  $entityName              Entity name (readOnly).
     * @param string|null             $note                    Note.
     * @param string                  $requesterId             Requester, as the ID of a `user` record (readOnly).
     * @param string                  $ruleId                  Rule, as the ID of an `approvalRule` record (readOnly).
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly bool $active,
        public readonly array $approverStatuses,
        public readonly ?string $currentApproverStatusId,
        public readonly ?string $currentStatusType,
        public readonly string $entityId,
        public readonly string $entityName,
        public readonly ?string $note,
        public readonly string $requesterId,
        public readonly string $ruleId,
    ) {
    }

    /**
     * Create a ApprovalDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                      self::str($data, 'id'),
            version:                 self::str($data, 'version'),
            createdDate:             self::int($data, 'createdDate'),
            lastModifiedDate:        self::int($data, 'lastModifiedDate'),
            active:                  self::bool($data, 'active'),
            approverStatuses:        array_map(
                static fn(array $item) => ApproverStatusDTO::fromArray($item),
                self::arr($data, 'approverStatuses'),
            ),
            currentApproverStatusId: self::strOrNull($data, 'currentApproverStatusId'),
            currentStatusType:       self::strOrNull($data, 'currentStatusType'),
            entityId:                self::str($data, 'entityId'),
            entityName:              self::str($data, 'entityName'),
            note:                    self::strOrNull($data, 'note'),
            requesterId:             self::str($data, 'requesterId'),
            ruleId:                  self::str($data, 'ruleId'),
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
