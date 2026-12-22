<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One movement on a cash register sheet.
 *
 * Endpoint: /api/v2/cashAccountTransaction
 *
 * @see \miralsoft\weclapp\api\Resource\CashAccountTransactionResource
 * @see \miralsoft\weclapp\api\DTO\CashAccountSheetDTO
 */
final class CashAccountTransactionDTO extends AbstractDTO
{
    /**
     * @param string      $id                   Internal weclapp ID (readOnly).
     * @param string      $version              Optimistic locking version string (readOnly).
     * @param int         $createdDate          Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate     Last modification timestamp in epoch milliseconds (readOnly).
     * @param string|null $amount               The amount as a decimal string. Negative for a disbursement.
     * @param string|null $cashAccountSheetId   ID of the sheet the movement was booked on.
     * @param string|null $accountId            ID of the ledger account the movement posts to.
     * @param bool        $cleared              Whether the movement has been matched against an open item.
     * @param string|null $currencyId           ID of the currency the amount is in.
     * @param string|null $description          The purpose text entered for the movement.
     * @param int|null    $effectiveDate        Value date in epoch milliseconds.
     * @param string|null $externalRecordNumber Record number from the system the movement was imported from.
     * @param string|null $origin               Where the movement came from, e.g. "MANUALLY" or "POS". The schema lists
     *                                          17 sources.
     * @param string|null $paymentMethodId      ID of the payment method.
     * @param string|null $paymentType          "RECEIPT" or "DISBURSEMENT".
     * @param string|null $taxId                ID of the tax rate applied to the movement.
     * @param string|null $createdById          ID of the user the record was created under.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $amount,
        public readonly ?string $cashAccountSheetId,
        public readonly ?string $accountId,
        public readonly bool $cleared,
        public readonly ?string $currencyId,
        public readonly ?string $description,
        public readonly ?int $effectiveDate,
        public readonly ?string $externalRecordNumber,
        public readonly ?string $origin,
        public readonly ?string $paymentMethodId,
        public readonly ?string $paymentType,
        public readonly ?string $taxId,
        public readonly ?string $createdById,
    ) {
    }

    /**
     * Create a CashAccountTransactionDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                   self::str($data, 'id'),
            version:              self::str($data, 'version'),
            createdDate:          self::int($data, 'createdDate'),
            lastModifiedDate:     self::int($data, 'lastModifiedDate'),
            amount:               self::strOrNull($data, 'amount'),
            cashAccountSheetId:   self::strOrNull($data, 'cashAccountSheetId'),
            accountId:            self::strOrNull($data, 'accountId'),
            cleared:              self::bool($data, 'cleared'),
            currencyId:           self::strOrNull($data, 'currencyId'),
            description:          self::strOrNull($data, 'description'),
            effectiveDate:        self::intOrNull($data, 'effectiveDate'),
            externalRecordNumber: self::strOrNull($data, 'externalRecordNumber'),
            origin:               self::strOrNull($data, 'origin'),
            paymentMethodId:      self::strOrNull($data, 'paymentMethodId'),
            paymentType:          self::strOrNull($data, 'paymentType'),
            taxId:                self::strOrNull($data, 'taxId'),
            createdById:          self::strOrNull($data, 'createdById'),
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
     * Returns $effectiveDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getEffectiveDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['effectiveDate' => $this->effectiveDate], 'effectiveDate');
    }
}
