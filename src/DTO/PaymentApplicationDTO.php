<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One payment applied to an open item.
 *
 * Read as part of an open item; the API has no endpoint of its own for it.
 *
 * @see \miralsoft\weclapp\api\DTO\SalesOpenItemDTO
 */
final class PaymentApplicationDTO extends AbstractDTO
{
    /**
     * @param string      $id                           Internal weclapp ID (readOnly).
     * @param string      $version                      Optimistic locking version string (readOnly).
     * @param int         $createdDate                  Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate             Last modification timestamp in epoch milliseconds (readOnly).
     * @param string|null $amountApplied                The amount applied to the item, as a decimal string.
     * @param string|null $amountAppliedOriginCurrency  The same amount in the currency the payment was made in.
     * @param string|null $amountCostsOfMonetaryTraffic Bank charges deducted from the payment, as a decimal string.
     * @param string|null $amountDiscountApplied        Discount granted with the payment, as a decimal string.
     * @param string|null $bankTransactionId            ID of the bank transaction the payment came from, where it came
     *                                                  from one.
     * @param string|null $cashTransactionId            ID of the cash transaction the payment came from, where it came
     *                                                  from one.
     * @param string|null $createdById                  ID of the user the record was created under.
     * @param string|null $openItemClearingId           ID of the clearing record that ties the payment and the open
     *                                                  item together.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $amountApplied,
        public readonly ?string $amountAppliedOriginCurrency,
        public readonly ?string $amountCostsOfMonetaryTraffic,
        public readonly ?string $amountDiscountApplied,
        public readonly ?string $bankTransactionId,
        public readonly ?string $cashTransactionId,
        public readonly ?string $createdById,
        public readonly ?string $openItemClearingId,
    ) {
    }

    /**
     * Create a PaymentApplicationDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                           self::str($data, 'id'),
            version:                      self::str($data, 'version'),
            createdDate:                  self::int($data, 'createdDate'),
            lastModifiedDate:             self::int($data, 'lastModifiedDate'),
            amountApplied:                self::strOrNull($data, 'amountApplied'),
            amountAppliedOriginCurrency:  self::strOrNull($data, 'amountAppliedOriginCurrency'),
            amountCostsOfMonetaryTraffic: self::strOrNull($data, 'amountCostsOfMonetaryTraffic'),
            amountDiscountApplied:        self::strOrNull($data, 'amountDiscountApplied'),
            bankTransactionId:            self::strOrNull($data, 'bankTransactionId'),
            cashTransactionId:            self::strOrNull($data, 'cashTransactionId'),
            createdById:                  self::strOrNull($data, 'createdById'),
            openItemClearingId:           self::strOrNull($data, 'openItemClearingId'),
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
