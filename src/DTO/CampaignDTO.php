<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A marketing campaign, with what it is expected to cost and bring in.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/campaign
 *
 * @see \miralsoft\weclapp\api\Resource\CampaignResource
 */
final class CampaignDTO extends AbstractDTO
{
    /**
     * @param string                   $id                        Internal weclapp ID (readOnly).
     * @param string                   $version                   Optimistic locking version string (readOnly).
     * @param int                      $createdDate               Creation timestamp in epoch milliseconds (readOnly).
     * @param int                      $lastModifiedDate          Last modification timestamp in epoch milliseconds
     *                                                            (readOnly).
     * @param int|null                 $campaignEndDate           Campaign end date, in epoch milliseconds.
     * @param string                   $campaignName              Campaign name.
     * @param string|null              $campaignNumber            Campaign number (readOnly).
     * @param int|null                 $campaignStartDate         Campaign start date, in epoch milliseconds.
     * @param string|null              $campaignType              Campaign type: one of the 10 values the schema
     *                                                            lists, e.g. "ADVERTISEMENT".
     * @param string|null              $description               Description, which may contain HTML.
     * @param string|null              $expectedCost              Expected cost, as a decimal string.
     * @param string|null              $expectedCostCurrencyId    Expected cost currency, as the ID of a `currency`
     *                                                            record.
     * @param string|null              $expectedResponseRate      Expected response rate, as a decimal string.
     * @param string|null              $expectedRevenue           Expected revenue, as a decimal string.
     * @param string|null              $expectedRevenueCurrencyId Expected revenue currency, as the ID of a `currency`
     *                                                            record.
     * @param string|null              $responsibleUserId         Responsible user, as the ID of a `user` record.
     * @param list<CustomAttributeDTO> $customAttributes          Custom attributes.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?int $campaignEndDate,
        public readonly string $campaignName,
        public readonly ?string $campaignNumber,
        public readonly ?int $campaignStartDate,
        public readonly ?string $campaignType,
        public readonly ?string $description,
        public readonly ?string $expectedCost,
        public readonly ?string $expectedCostCurrencyId,
        public readonly ?string $expectedResponseRate,
        public readonly ?string $expectedRevenue,
        public readonly ?string $expectedRevenueCurrencyId,
        public readonly ?string $responsibleUserId,
        public readonly array $customAttributes,
    ) {
    }

    /**
     * Create a CampaignDTO from a raw weclapp API response array.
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
            campaignEndDate:           self::intOrNull($data, 'campaignEndDate'),
            campaignName:              self::str($data, 'campaignName'),
            campaignNumber:            self::strOrNull($data, 'campaignNumber'),
            campaignStartDate:         self::intOrNull($data, 'campaignStartDate'),
            campaignType:              self::strOrNull($data, 'campaignType'),
            description:               self::strOrNull($data, 'description'),
            expectedCost:              self::strOrNull($data, 'expectedCost'),
            expectedCostCurrencyId:    self::strOrNull($data, 'expectedCostCurrencyId'),
            expectedResponseRate:      self::strOrNull($data, 'expectedResponseRate'),
            expectedRevenue:           self::strOrNull($data, 'expectedRevenue'),
            expectedRevenueCurrencyId: self::strOrNull($data, 'expectedRevenueCurrencyId'),
            responsibleUserId:         self::strOrNull($data, 'responsibleUserId'),
            customAttributes:          array_map(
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
     * Returns $campaignEndDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getCampaignEndDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['campaignEndDate' => $this->campaignEndDate], 'campaignEndDate');
    }

    /**
     * Returns $campaignStartDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getCampaignStartDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['campaignStartDate' => $this->campaignStartDate], 'campaignStartDate');
    }
}
