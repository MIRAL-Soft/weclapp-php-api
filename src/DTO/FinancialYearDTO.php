<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A financial year and the periods it is divided into.
 *
 * Endpoint: /api/v2/financialYear
 *
 * @see \miralsoft\weclapp\api\Resource\FinancialYearResource
 * @see \miralsoft\weclapp\api\DTO\PeriodDTO
 */
final class FinancialYearDTO extends AbstractDTO
{
    /**
     * @param string          $id               Internal weclapp ID (readOnly).
     * @param string          $version          Optimistic locking version string (readOnly).
     * @param int             $createdDate      Creation timestamp in epoch milliseconds (readOnly).
     * @param int             $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param string          $name             The year as it is shown, e.g. "2026".
     * @param string|null     $status           "CURRENT", "PLANNED", "CLOSED" or "PRELIMINARY_CLOSED".
     * @param int|null        $validFrom        First day of the year in epoch milliseconds.
     * @param int|null        $validTo          Last day of the year in epoch milliseconds.
     * @param list<PeriodDTO> $periods          The periods the year is divided into, in the order the API returns them.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $name,
        public readonly ?string $status,
        public readonly ?int $validFrom,
        public readonly ?int $validTo,
        public readonly array $periods,
    ) {
    }

    /**
     * Create a FinancialYearDTO from a raw weclapp API response array.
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
            status:           self::strOrNull($data, 'status'),
            validFrom:        self::intOrNull($data, 'validFrom'),
            validTo:          self::intOrNull($data, 'validTo'),
            periods:          array_map(
                static fn(array $item) => PeriodDTO::fromArray($item),
                self::arr($data, 'periods'),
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
     * Returns $validFrom as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getValidFrom(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['validFrom' => $this->validFrom], 'validFrom');
    }

    /**
     * Returns $validTo as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getValidTo(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['validTo' => $this->validTo], 'validTo');
    }
}
