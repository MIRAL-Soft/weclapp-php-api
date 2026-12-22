<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One account of the tenant's chart of accounts.
 *
 * Endpoint: /api/v2/ledgerAccount
 *
 * @see \miralsoft\weclapp\api\Resource\LedgerAccountResource
 */
final class LedgerAccountDTO extends AbstractDTO
{
    /**
     * @param string      $id               Internal weclapp ID (readOnly).
     * @param string      $version          Optimistic locking version string (readOnly).
     * @param int         $createdDate      Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param string      $accountNumber    The account number as the chart of accounts shows it, e.g. "4970".
     * @param string|null $description      The account name, e.g. "Versicherungsentschaedigungen".
     * @param string|null $type             "IMPERSONAL_ACCOUNT", "PERSONAL_ACCOUNT" or "CARRY_FORWARD_ACCOUNT".
     * @param string|null $balanceSheetItem Which balance sheet item the account rolls up into, e.g. "REVENUE_ACCOUNTS".
     *                                      The schema lists 32 of them.
     * @param bool        $automatic        Whether weclapp maintains the account itself rather than the tenant.
     * @param string|null $parentAccountId  ID of the account this one hangs under, if any.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $accountNumber,
        public readonly ?string $description,
        public readonly ?string $type,
        public readonly ?string $balanceSheetItem,
        public readonly bool $automatic,
        public readonly ?string $parentAccountId,
    ) {
    }

    /**
     * Create a LedgerAccountDTO from a raw weclapp API response array.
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
            accountNumber:    self::str($data, 'accountNumber'),
            description:      self::strOrNull($data, 'description'),
            type:             self::strOrNull($data, 'type'),
            balanceSheetItem: self::strOrNull($data, 'balanceSheetItem'),
            automatic:        self::bool($data, 'automatic'),
            parentAccountId:  self::strOrNull($data, 'parentAccountId'),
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
