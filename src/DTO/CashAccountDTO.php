<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A cash register, with references to its sheets.
 *
 * Endpoint: /api/v2/cashAccount
 *
 * @see \miralsoft\weclapp\api\Resource\CashAccountResource
 * @see \miralsoft\weclapp\api\DTO\CashAccountSheetDTO
 */
final class CashAccountDTO extends AbstractDTO
{
    /**
     * @param string      $id                Internal weclapp ID (readOnly).
     * @param string      $version           Optimistic locking version string (readOnly).
     * @param int         $createdDate       Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate  Last modification timestamp in epoch milliseconds (readOnly).
     * @param string|null $description       The name of the register, e.g. "Standardkasse".
     * @param bool        $active            Whether the register is still in use.
     * @param string|null $accountId         ID of the ledger account the register posts to.
     * @param string|null $currencyId        ID of the currency the register is kept in.
     * @param string|null $openingBalance    Balance the register started from, as a decimal string.
     * @param string|null $treasurerId       ID of the user who holds the register.
     * @param string|null $dcoCashLedger     Cash ledger identifier for the DCO accounting export.
     * @param list<array> $cashAccountSheets References to the register's sheets, as [{id}]. Load them through
     *                                       CashAccountSheetResource.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $description,
        public readonly bool $active,
        public readonly ?string $accountId,
        public readonly ?string $currencyId,
        public readonly ?string $openingBalance,
        public readonly ?string $treasurerId,
        public readonly ?string $dcoCashLedger,
        public readonly array $cashAccountSheets,
    ) {
    }

    /**
     * Create a CashAccountDTO from a raw weclapp API response array.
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
            description:       self::strOrNull($data, 'description'),
            active:            self::bool($data, 'active'),
            accountId:         self::strOrNull($data, 'accountId'),
            currencyId:        self::strOrNull($data, 'currencyId'),
            openingBalance:    self::strOrNull($data, 'openingBalance'),
            treasurerId:       self::strOrNull($data, 'treasurerId'),
            dcoCashLedger:     self::strOrNull($data, 'dcoCashLedger'),
            cashAccountSheets: self::arr($data, 'cashAccountSheets'),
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
