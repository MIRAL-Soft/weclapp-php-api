<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A tax rate with the ledger accounts it posts to.
 *
 * Endpoint: /api/v2/tax
 *
 * Fields marked as not populated in the reference tenant exist in the specification but were
 * absent from every record read while this DTO was written. They are mapped all the same.
 *
 * @see \miralsoft\weclapp\api\Resource\TaxResource
 */
final class TaxDTO extends AbstractDTO
{
    /**
     * @param string      $id                       Internal weclapp ID (readOnly).
     * @param string      $version                  Optimistic locking version string (readOnly).
     * @param int         $createdDate              Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate         Last modification timestamp in epoch milliseconds (readOnly).
     * @param string      $name                     The rate as it is shown in the user interface, e.g. "19% USt".
     * @param string|null $taxValue                 The rate itself as a decimal string, e.g. "19".
     * @param string|null $taxType                  "VALUE_ADDED_TAX", "INPUT_VAT", "INPUT_VAT_REVERSED" or
                                                    "IMPORT_SALES_TAX".
     * @param string|null $taxKey                   Country-specific key, e.g. "DE_ADD_STANDARD". The schema lists 845
                                                    of them.
     * @param string|null $accountId                ID of the ledger account this tax posts to.
     * @param string|null $contraAccountId          ID of the contra account.
     * @param string|null $defaultNominalAccountId  ID of the default nominal account.
     * @param string|null $defaultDiscountAccountId ID of the account used for discounts.
     * @param string|null $depositAccountId         ID of the deposit account.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $name,
        public readonly ?string $taxValue,
        public readonly ?string $taxType,
        public readonly ?string $taxKey,
        public readonly ?string $accountId,
        public readonly ?string $contraAccountId,
        public readonly ?string $defaultNominalAccountId,
        public readonly ?string $defaultDiscountAccountId,
        public readonly ?string $depositAccountId,
    ) {
    }

    /**
     * Create a TaxDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                       self::str($data, 'id'),
            version:                  self::str($data, 'version'),
            createdDate:              self::int($data, 'createdDate'),
            lastModifiedDate:         self::int($data, 'lastModifiedDate'),
            name:                     self::str($data, 'name'),
            taxValue:                 self::strOrNull($data, 'taxValue'),
            taxType:                  self::strOrNull($data, 'taxType'),
            taxKey:                   self::strOrNull($data, 'taxKey'),
            accountId:                self::strOrNull($data, 'accountId'),
            contraAccountId:          self::strOrNull($data, 'contraAccountId'),
            defaultNominalAccountId:  self::strOrNull($data, 'defaultNominalAccountId'),
            defaultDiscountAccountId: self::strOrNull($data, 'defaultDiscountAccountId'),
            depositAccountId:         self::strOrNull($data, 'depositAccountId'),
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
