<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One payment within a payment run.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/paymentRunItem
 *
 * @see \miralsoft\weclapp\api\Resource\PaymentRunItemResource
 */
final class PaymentRunItemDTO extends AbstractDTO
{
    /**
     * @param string           $id                    Internal weclapp ID (readOnly).
     * @param string           $version               Optimistic locking version string (readOnly).
     * @param int              $createdDate           Creation timestamp in epoch milliseconds (readOnly).
     * @param int              $lastModifiedDate      Last modification timestamp in epoch milliseconds (readOnly).
     * @param string|null      $amountDiscount        Amount discount, as a decimal string (readOnly).
     * @param string|null      $amountPayment         Amount payment, as a decimal string (readOnly).
     * @param string|null      $bankAccountId         Bank account, as the ID of a `bankAccount` record.
     * @param string|null      $bankTransactionId     ID of the bank transaction (readOnly).
     * @param bool             $cleared               Cleared (readOnly).
     * @param string|null      $conversionRate        Conversion rate, as a decimal string (readOnly).
     * @param int              $conversionRateDate    Conversion rate date, in epoch milliseconds (readOnly).
     * @param string|null      $partyBankAccountId    ID of the party bank account.
     * @param string           $paymentRunId          Payment run, as the ID of a `paymentRun` record (readOnly).
     * @param string|null      $paymentRunPaymentType Payment run payment type: "NONE", "ONLINE", "SEPA" or "SWIFT"
     *                                                (readOnly).
     * @param string           $purchaseOpenItemId    Purchase open item, as the ID of a `purchaseOpenItem` record
     *                                                (readOnly).
     * @param string|null      $purpose               Purpose.
     * @param CurrencyDTO|null $recordCurrency        Record currency, or null when the API sends none (readOnly).
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $amountDiscount,
        public readonly ?string $amountPayment,
        public readonly ?string $bankAccountId,
        public readonly ?string $bankTransactionId,
        public readonly bool $cleared,
        public readonly ?string $conversionRate,
        public readonly int $conversionRateDate,
        public readonly ?string $partyBankAccountId,
        public readonly string $paymentRunId,
        public readonly ?string $paymentRunPaymentType,
        public readonly string $purchaseOpenItemId,
        public readonly ?string $purpose,
        public readonly ?CurrencyDTO $recordCurrency,
    ) {
    }

    /**
     * Create a PaymentRunItemDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        $recordCurrency = isset($data['recordCurrency']) && is_array($data['recordCurrency'])
            ? CurrencyDTO::fromArray($data['recordCurrency'])
            : null;

        return new static(
            id:                    self::str($data, 'id'),
            version:               self::str($data, 'version'),
            createdDate:           self::int($data, 'createdDate'),
            lastModifiedDate:      self::int($data, 'lastModifiedDate'),
            amountDiscount:        self::strOrNull($data, 'amountDiscount'),
            amountPayment:         self::strOrNull($data, 'amountPayment'),
            bankAccountId:         self::strOrNull($data, 'bankAccountId'),
            bankTransactionId:     self::strOrNull($data, 'bankTransactionId'),
            cleared:               self::bool($data, 'cleared'),
            conversionRate:        self::strOrNull($data, 'conversionRate'),
            conversionRateDate:    self::int($data, 'conversionRateDate'),
            partyBankAccountId:    self::strOrNull($data, 'partyBankAccountId'),
            paymentRunId:          self::str($data, 'paymentRunId'),
            paymentRunPaymentType: self::strOrNull($data, 'paymentRunPaymentType'),
            purchaseOpenItemId:    self::str($data, 'purchaseOpenItemId'),
            purpose:               self::strOrNull($data, 'purpose'),
            recordCurrency:        $recordCurrency,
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
     * Returns $conversionRateDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getConversionRateDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['conversionRateDate' => $this->conversionRateDate], 'conversionRateDate');
    }
}
