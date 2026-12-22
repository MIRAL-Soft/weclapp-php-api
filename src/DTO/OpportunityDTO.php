<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A sales opportunity on its way through the pipeline.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/opportunity
 *
 * @see \miralsoft\weclapp\api\Resource\OpportunityResource
 */
final class OpportunityDTO extends AbstractDTO
{
    /**
     * @param string                     $id                    Internal weclapp ID (readOnly).
     * @param string                     $version               Optimistic locking version string (readOnly).
     * @param int                        $createdDate           Creation timestamp in epoch milliseconds (readOnly).
     * @param int                        $lastModifiedDate      Last modification timestamp in epoch milliseconds
     *                                                          (readOnly).
     * @param string|null                $contactId             Contact, as the ID of a `party` record.
     * @param string|null                $creatorId             Creator, as the ID of a `user` record (readOnly).
     * @param string                     $customerId            Customer, as the ID of a `party` record.
     * @param string|null                $description           Description, which may contain HTML.
     * @param int|null                   $expectedDeliveryDate  Expected delivery date, in epoch milliseconds.
     * @param int|null                   $expectedSignatureDate Expected signature date, in epoch milliseconds.
     * @param bool                       $hotLead               Hot lead.
     * @param string                     $name                  Name.
     * @param int|null                   $nextCallDate          Next call date, in epoch milliseconds.
     * @param string|null                $opportunityNumber     Opportunity number.
     * @param string|null                $responsibleUserId     Responsible user, as the ID of a `user` record.
     * @param string|null                $revenue               Revenue, as a decimal string.
     * @param string|null                $salesChannel          Sales channel: one of the 600 values the schema lists,
     *                                                          e.g. "GROSS1".
     * @param int                        $salesProbability      Sales probability.
     * @param list<SalesStageHistoryDTO> $salesStageHistory     Sales stage history (readOnly).
     * @param string                     $salesStageId          Sales stage, as the ID of a `salesStage` record.
     * @param int|null                   $startDate             Start date, in epoch milliseconds.
     * @param list<string>               $tags                  Tags.
     * @param list<array>                $topics                Topics, as bare id references.
     * @param string|null                $winLossDescription    Win loss description.
     * @param string|null                $winLossReasonId       Win loss reason, as the ID of a configurable list
     *                                                          entry.
     * @param list<CustomAttributeDTO>   $customAttributes      Custom attributes.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $contactId,
        public readonly ?string $creatorId,
        public readonly string $customerId,
        public readonly ?string $description,
        public readonly ?int $expectedDeliveryDate,
        public readonly ?int $expectedSignatureDate,
        public readonly bool $hotLead,
        public readonly string $name,
        public readonly ?int $nextCallDate,
        public readonly ?string $opportunityNumber,
        public readonly ?string $responsibleUserId,
        public readonly ?string $revenue,
        public readonly ?string $salesChannel,
        public readonly int $salesProbability,
        public readonly array $salesStageHistory,
        public readonly string $salesStageId,
        public readonly ?int $startDate,
        public readonly array $tags,
        public readonly array $topics,
        public readonly ?string $winLossDescription,
        public readonly ?string $winLossReasonId,
        public readonly array $customAttributes,
    ) {
    }

    /**
     * Create a OpportunityDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                    self::str($data, 'id'),
            version:               self::str($data, 'version'),
            createdDate:           self::int($data, 'createdDate'),
            lastModifiedDate:      self::int($data, 'lastModifiedDate'),
            contactId:             self::strOrNull($data, 'contactId'),
            creatorId:             self::strOrNull($data, 'creatorId'),
            customerId:            self::str($data, 'customerId'),
            description:           self::strOrNull($data, 'description'),
            expectedDeliveryDate:  self::intOrNull($data, 'expectedDeliveryDate'),
            expectedSignatureDate: self::intOrNull($data, 'expectedSignatureDate'),
            hotLead:               self::bool($data, 'hotLead'),
            name:                  self::str($data, 'name'),
            nextCallDate:          self::intOrNull($data, 'nextCallDate'),
            opportunityNumber:     self::strOrNull($data, 'opportunityNumber'),
            responsibleUserId:     self::strOrNull($data, 'responsibleUserId'),
            revenue:               self::strOrNull($data, 'revenue'),
            salesChannel:          self::strOrNull($data, 'salesChannel'),
            salesProbability:      self::int($data, 'salesProbability'),
            salesStageHistory:     array_map(
                static fn(array $item) => SalesStageHistoryDTO::fromArray($item),
                self::arr($data, 'salesStageHistory'),
            ),
            salesStageId:          self::str($data, 'salesStageId'),
            startDate:             self::intOrNull($data, 'startDate'),
            tags:                  self::arr($data, 'tags'),
            topics:                self::arr($data, 'topics'),
            winLossDescription:    self::strOrNull($data, 'winLossDescription'),
            winLossReasonId:       self::strOrNull($data, 'winLossReasonId'),
            customAttributes:      array_map(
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
     * Returns $expectedDeliveryDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getExpectedDeliveryDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['expectedDeliveryDate' => $this->expectedDeliveryDate], 'expectedDeliveryDate');
    }

    /**
     * Returns $expectedSignatureDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getExpectedSignatureDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(
            ['expectedSignatureDate' => $this->expectedSignatureDate],
            'expectedSignatureDate',
        );
    }

    /**
     * Returns $nextCallDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getNextCallDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['nextCallDate' => $this->nextCallDate], 'nextCallDate');
    }

    /**
     * Returns $startDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getStartDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['startDate' => $this->startDate], 'startDate');
    }
}
