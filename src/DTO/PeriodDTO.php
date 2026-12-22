<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One accounting period of a financial year.
 *
 * Read as part of a financial year; the API has no endpoint of its own for it.
 *
 * @see \miralsoft\weclapp\api\DTO\FinancialYearDTO
 */
final class PeriodDTO extends AbstractDTO
{
    /**
     * @param string   $id               Internal weclapp ID (readOnly).
     * @param string   $version          Optimistic locking version string (readOnly).
     * @param int      $createdDate      Creation timestamp in epoch milliseconds (readOnly).
     * @param int      $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param string   $financialYearId  ID of the financial year this period belongs to.
     * @param string   $name             The period as it is shown, e.g. "01/2021".
     * @param int      $periodNumber     Position of the period within the year, counting from 1.
     * @param bool     $open             Whether the period still accepts postings.
     * @param int|null $validFrom        First day of the period in epoch milliseconds.
     * @param int|null $validTo          Last day of the period in epoch milliseconds.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $financialYearId,
        public readonly string $name,
        public readonly int $periodNumber,
        public readonly bool $open,
        public readonly ?int $validFrom,
        public readonly ?int $validTo,
    ) {
    }

    /**
     * Create a PeriodDTO from a raw weclapp API response array.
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
            financialYearId:  self::str($data, 'financialYearId'),
            name:             self::str($data, 'name'),
            periodNumber:     self::int($data, 'periodNumber'),
            open:             self::bool($data, 'open'),
            validFrom:        self::intOrNull($data, 'validFrom'),
            validTo:          self::intOrNull($data, 'validTo'),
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
