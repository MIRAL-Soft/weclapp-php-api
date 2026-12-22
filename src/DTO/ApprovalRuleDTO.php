<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A rule saying which event needs whose approval.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/approvalRule
 *
 * @see \miralsoft\weclapp\api\Resource\ApprovalRuleResource
 */
final class ApprovalRuleDTO extends AbstractDTO
{
    /**
     * @param string            $id                Internal weclapp ID (readOnly).
     * @param string            $version           Optimistic locking version string (readOnly).
     * @param int               $createdDate       Creation timestamp in epoch milliseconds (readOnly).
     * @param int               $lastModifiedDate  Last modification timestamp in epoch milliseconds (readOnly).
     * @param bool              $active            Active.
     * @param list<ApproverDTO> $approvers         Approvers.
     * @param string|null       $conditionAmount   Condition amount, as a decimal string.
     * @param string|null       $conditionType     Condition type: "HEADER_DISCOUNT_FROM", "HEADER_SURCHARGE_FROM",
     *                                             "ITEM_DISCOUNT_FROM", "MARGIN_AMOUNT_FROM",
     *                                             "MARGIN_PERCENTAGE_FROM", "TOTAL_GROSS_AMOUNT_FROM" or
     *                                             "TOTAL_NET_AMOUNT_FROM".
     * @param string|null       $event             Event: one of the 12 values the schema lists, e.g.
     *                                             "PURCHASE_INVOICE_CHECKED".
     * @param string|null       $name              Name.
     * @param string|null       $requesterGroupId  Requester group, as the ID of an `approvalGroup` record.
     * @param string|null       $requesterPersonId Requester person, as the ID of a `user` record.
     * @param list<string>      $salesInvoiceTypes Sales invoice types, each "ADVANCE_PAYMENT_INVOICE", "CREDIT_NOTE",
     *                                             "FINAL_INVOICE", "PART_PAYMENT_INVOICE", "PREPAYMENT_INVOICE",
     *                                             "RETAIL_INVOICE" or "STANDARD_INVOICE".
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly bool $active,
        public readonly array $approvers,
        public readonly ?string $conditionAmount,
        public readonly ?string $conditionType,
        public readonly ?string $event,
        public readonly ?string $name,
        public readonly ?string $requesterGroupId,
        public readonly ?string $requesterPersonId,
        public readonly array $salesInvoiceTypes,
    ) {
    }

    /**
     * Create a ApprovalRuleDTO from a raw weclapp API response array.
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
            active:            self::bool($data, 'active'),
            approvers:         array_map(
                static fn(array $item) => ApproverDTO::fromArray($item),
                self::arr($data, 'approvers'),
            ),
            conditionAmount:   self::strOrNull($data, 'conditionAmount'),
            conditionType:     self::strOrNull($data, 'conditionType'),
            event:             self::strOrNull($data, 'event'),
            name:              self::strOrNull($data, 'name'),
            requesterGroupId:  self::strOrNull($data, 'requesterGroupId'),
            requesterPersonId: self::strOrNull($data, 'requesterPersonId'),
            salesInvoiceTypes: self::arr($data, 'salesInvoiceTypes'),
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
