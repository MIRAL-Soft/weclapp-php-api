<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A rule that decides which tax rate applies to a record.
 *
 * A rule names the conditions it applies under, such as the dispatch and recipient country, the
 * party type and whether the VAT ID checked out, together with the tax rate it selects.
 *
 * Endpoint: /api/v2/taxDeterminationRule
 *
 * @see \miralsoft\weclapp\api\Resource\TaxDeterminationRuleResource
 * @see \miralsoft\weclapp\api\DTO\TaxDTO
 */
final class TaxDeterminationRuleDTO extends AbstractDTO
{
    /**
     * @param string      $id                             Internal weclapp ID (readOnly).
     * @param string      $version                        Optimistic locking version string (readOnly).
     * @param int         $createdDate                    Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate               Last modification timestamp in epoch milliseconds (readOnly).
     * @param string      $taxId                          ID of the tax rate the rule selects.
     * @param bool        $sales                          True for a rule on the sales side, false for one on the
     *                                                    purchasing side.
     * @param bool        $validVatId                     Whether the rule only applies when the party has a VAT ID that
     *                                                    checked out.
     * @param string|null $dispatchCountryCode            ISO country code the goods leave from, e.g. "DE".
     * @param string|null $recipientCountryCode           ISO country code the goods go to, e.g. "DE".
     * @param string|null $partyType                      "ORGANIZATION" or "PERSON", when the rule is limited to one of
     *                                                    them.
     * @param string|null $taxRateType                    "STANDARD", "REDUCED", "SLIGHTLY_REDUCED", "SUPER_REDUCED" or
     *                                                    "ZERO".
     * @param string|null $accountingCodeId               ID of the accounting code the rule posts to.
     * @param string|null $customerDebtorAccountingCodeId ID of the debtor accounting code the rule posts to.
     * @param int|null    $startDate                      First day the rule applies, in epoch milliseconds.
     * @param int|null    $endDate                        Last day the rule applies, in epoch milliseconds.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $taxId,
        public readonly bool $sales,
        public readonly bool $validVatId,
        public readonly ?string $dispatchCountryCode,
        public readonly ?string $recipientCountryCode,
        public readonly ?string $partyType,
        public readonly ?string $taxRateType,
        public readonly ?string $accountingCodeId,
        public readonly ?string $customerDebtorAccountingCodeId,
        public readonly ?int $startDate,
        public readonly ?int $endDate,
    ) {
    }

    /**
     * Create a TaxDeterminationRuleDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                             self::str($data, 'id'),
            version:                        self::str($data, 'version'),
            createdDate:                    self::int($data, 'createdDate'),
            lastModifiedDate:               self::int($data, 'lastModifiedDate'),
            taxId:                          self::str($data, 'taxId'),
            sales:                          self::bool($data, 'sales'),
            validVatId:                     self::bool($data, 'validVatId'),
            dispatchCountryCode:            self::strOrNull($data, 'dispatchCountryCode'),
            recipientCountryCode:           self::strOrNull($data, 'recipientCountryCode'),
            partyType:                      self::strOrNull($data, 'partyType'),
            taxRateType:                    self::strOrNull($data, 'taxRateType'),
            accountingCodeId:               self::strOrNull($data, 'accountingCodeId'),
            customerDebtorAccountingCodeId: self::strOrNull($data, 'customerDebtorAccountingCodeId'),
            startDate:                      self::intOrNull($data, 'startDate'),
            endDate:                        self::intOrNull($data, 'endDate'),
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

    /**
     * Returns $endDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getEndDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['endDate' => $this->endDate], 'endDate');
    }
}
