<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One accounting transaction with its posting lines.
 *
 * Endpoint: /api/v2/accountingTransaction
 *
 * @see \miralsoft\weclapp\api\Resource\AccountingTransactionResource
 * @see \miralsoft\weclapp\api\DTO\AccountingTransactionDetailDTO
 */
final class AccountingTransactionDTO extends AbstractDTO
{
    /**
     * @param string                               $id                       Internal weclapp ID (readOnly).
     * @param string                               $version                  Optimistic locking version string
     *                                                                       (readOnly).
     * @param int                                  $createdDate              Creation timestamp in epoch milliseconds
     *                                                                       (readOnly).
     * @param int                                  $lastModifiedDate         Last modification timestamp in epoch
     *                                                                       milliseconds (readOnly).
     * @param string|null                          $transactionNumber        The transaction number weclapp assigned.
     * @param int|null                             $transactionDate          Posting date in epoch milliseconds.
     * @param string|null                          $type                     The booking type, e.g. "INCOMING_INVOICE"
     *                                                                       or "CARRY_FORWARD". The schema lists 11 of
     *                                                                       them.
     * @param string|null                          $status                   "DRAFT", "ESTABLISHED" or
     *                                                                       "PREBATCHBOOKING".
     * @param bool                                 $draft                    Whether the transaction is still a draft.
     * @param bool                                 $reverseTransaction       Whether this transaction reverses another
     *                                                                       one.
     * @param string|null                          $currencyId               ID of the currency the amounts are in.
     * @param string|null                          $conversionRate           Rate used to convert into the tenant
     *                                                                       currency, as a decimal string.
     * @param int|null                             $conversionRateDate       Date the conversion rate was taken from, in
     *                                                                       epoch milliseconds.
     * @param string|null                          $internalRecordNumber     Record number of the weclapp document
     *                                                                       behind the transaction.
     * @param string|null                          $externalRecordNumber     Record number from the system the
     *                                                                       transaction was imported from.
     * @param int|null                             $accountingImportDate     When the transaction was handed to
     *                                                                       accounting, in epoch milliseconds.
     * @param int|null                             $transactionEstablishDate When the transaction was established, in
     *                                                                       epoch milliseconds.
     * @param list<AccountingTransactionDetailDTO> $transactionDetails       The posting lines. Amounts are positive;
     *                                                                       $debitCredit gives the side. The debit
     *                                                                       total equals the credit total.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $transactionNumber,
        public readonly ?int $transactionDate,
        public readonly ?string $type,
        public readonly ?string $status,
        public readonly bool $draft,
        public readonly bool $reverseTransaction,
        public readonly ?string $currencyId,
        public readonly ?string $conversionRate,
        public readonly ?int $conversionRateDate,
        public readonly ?string $internalRecordNumber,
        public readonly ?string $externalRecordNumber,
        public readonly ?int $accountingImportDate,
        public readonly ?int $transactionEstablishDate,
        public readonly array $transactionDetails,
    ) {
    }

    /**
     * Create a AccountingTransactionDTO from a raw weclapp API response array.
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
            transactionNumber:        self::strOrNull($data, 'transactionNumber'),
            transactionDate:          self::intOrNull($data, 'transactionDate'),
            type:                     self::strOrNull($data, 'type'),
            status:                   self::strOrNull($data, 'status'),
            draft:                    self::bool($data, 'draft'),
            reverseTransaction:       self::bool($data, 'reverseTransaction'),
            currencyId:               self::strOrNull($data, 'currencyId'),
            conversionRate:           self::strOrNull($data, 'conversionRate'),
            conversionRateDate:       self::intOrNull($data, 'conversionRateDate'),
            internalRecordNumber:     self::strOrNull($data, 'internalRecordNumber'),
            externalRecordNumber:     self::strOrNull($data, 'externalRecordNumber'),
            accountingImportDate:     self::intOrNull($data, 'accountingImportDate'),
            transactionEstablishDate: self::intOrNull($data, 'transactionEstablishDate'),
            transactionDetails:       array_map(
                static fn(array $item) => AccountingTransactionDetailDTO::fromArray($item),
                self::arr($data, 'transactionDetails'),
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
     * Returns $transactionDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getTransactionDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['transactionDate' => $this->transactionDate], 'transactionDate');
    }

    /**
     * Returns $conversionRateDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getConversionRateDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['conversionRateDate' => $this->conversionRateDate], 'conversionRateDate');
    }

    /**
     * Returns $accountingImportDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getAccountingImportDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['accountingImportDate' => $this->accountingImportDate], 'accountingImportDate');
    }

    /**
     * Returns $transactionEstablishDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getTransactionEstablishDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(
            ['transactionEstablishDate' => $this->transactionEstablishDate],
            'transactionEstablishDate',
        );
    }
}
