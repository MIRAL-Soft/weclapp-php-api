<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * The link between a campaign and one party.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/campaignParticipant
 *
 * @see \miralsoft\weclapp\api\Resource\CampaignParticipantResource
 */
final class CampaignParticipantDTO extends AbstractDTO
{
    /**
     * @param string $id               Internal weclapp ID (readOnly).
     * @param string $version          Optimistic locking version string (readOnly).
     * @param int    $createdDate      Creation timestamp in epoch milliseconds (readOnly).
     * @param int    $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param string $campaignId       Campaign, as the ID of a `campaign` record.
     * @param bool   $participation    Participation.
     * @param string $partyId          Party, as the ID of a `party` record.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $campaignId,
        public readonly bool $participation,
        public readonly string $partyId,
    ) {
    }

    /**
     * Create a CampaignParticipantDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:               self::str($data, 'id'),
            version:          self::str($data, 'version'),
            createdDate:      self::int($data, 'createdDate'),
            lastModifiedDate: self::int($data, 'lastModifiedDate'),
            campaignId:       self::str($data, 'campaignId'),
            participation:    self::bool($data, 'participation'),
            partyId:          self::str($data, 'partyId'),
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
