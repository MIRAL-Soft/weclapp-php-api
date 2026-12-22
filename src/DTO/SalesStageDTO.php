<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One stage of the sales pipeline an opportunity moves through.
 *
 * Unlike weclapp's other lookup tables this one has no active flag and no sort position. It
 * carries a win probability instead, which is what orders the pipeline.
 *
 * Endpoint: /api/v2/salesStage
 *
 * @see \miralsoft\weclapp\api\Resource\SalesStageResource
 */
final class SalesStageDTO extends AbstractDTO
{
    /**
     * @param string $id               Internal weclapp ID (readOnly).
     * @param string $version          Optimistic locking version string (readOnly).
     * @param int    $createdDate      Creation timestamp in epoch milliseconds (readOnly).
     * @param int    $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param string $name             The stage as it is shown, e.g. "Lost".
     * @param int    $probability      Chance of winning at this stage, as a whole percentage from 0 to 100.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $name,
        public readonly int $probability,
    ) {
    }

    /**
     * Create a SalesStageDTO from a raw weclapp API response array.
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
            name:             self::str($data, 'name'),
            probability:      self::int($data, 'probability'),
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
