<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One movement on a bank account, as the bank delivered it.
 *
 * Endpoint: /api/v2/bankTransaction
 *
 * @see \miralsoft\weclapp\api\Resource\BankTransactionResource
 * @see \miralsoft\weclapp\api\DTO\BankAccountDTO
 */
final class BankTransactionDTO extends AbstractDTO
{
    /**
     * @param string      $id                                 Internal weclapp ID (readOnly).
     * @param string      $version                            Optimistic locking version string (readOnly).
     * @param int         $createdDate                        Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate                   Last modification timestamp in epoch milliseconds
     *                                                        (readOnly).
     * @param string|null $amount                             The amount as a decimal string. Negative for a
     *                                                        disbursement.
     * @param string|null $amountCostsOfMonetaryTraffic       Bank charges carried on the transaction, as a decimal
     *                                                        string.
     * @param string|null $bankAccountId                      ID of the bank account the movement belongs to (readOnly).
     * @param bool        $cleared                            Whether the transaction has been matched against an open
     *                                                        item.
     * @param string|null $currencyId                         ID of the currency the amount is in.
     * @param string|null $description                        The purpose text as the bank delivered it.
     * @param int|null    $effectiveDate                      Value date in epoch milliseconds.
     * @param string|null $paymentType                        "RECEIPT" or "DISBURSEMENT".
     * @param string|null $paymentMethodId                    ID of the payment method.
     * @param string|null $partyId                            ID of the party weclapp matched the movement to
     *                                                        (readOnly).
     * @param string|null $createdById                        ID of the user the record was created under.
     * @param string|null $origin                             Where the movement came from, e.g. "QWIST", "CAMT053" or
     *                                                        "MANUALLY". The schema lists 17 sources.
     * @param string|null $externalRecordNumber               Record number from the system the movement was imported
     *                                                        from.
     * @param string|null $ecommerceId                        Identifier the e-commerce platform gave the payment.
     * @param string|null $additionalEcommerceId              Second e-commerce identifier, where the platform supplies
     *                                                        one.
     * @param string|null $externalConnectionId               ID of the external connection the movement was imported
     *                                                        through.
     * @param string|null $accountForCostsOfMonetaryTrafficId ID of the ledger account bank charges are posted to.
     * @param string|null $accountForDunningFeeId             ID of the ledger account dunning fees are posted to.
     * @param string|null $paymentToleranceAccountId          ID of the ledger account a payment difference within
     *                                                        tolerance is posted to.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $amount,
        public readonly ?string $amountCostsOfMonetaryTraffic,
        public readonly ?string $bankAccountId,
        public readonly bool $cleared,
        public readonly ?string $currencyId,
        public readonly ?string $description,
        public readonly ?int $effectiveDate,
        public readonly ?string $paymentType,
        public readonly ?string $paymentMethodId,
        public readonly ?string $partyId,
        public readonly ?string $createdById,
        public readonly ?string $origin,
        public readonly ?string $externalRecordNumber,
        public readonly ?string $ecommerceId,
        public readonly ?string $additionalEcommerceId,
        public readonly ?string $externalConnectionId,
        public readonly ?string $accountForCostsOfMonetaryTrafficId,
        public readonly ?string $accountForDunningFeeId,
        public readonly ?string $paymentToleranceAccountId,
    ) {
    }

    /**
     * Create a BankTransactionDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                                 self::str($data, 'id'),
            version:                            self::str($data, 'version'),
            createdDate:                        self::int($data, 'createdDate'),
            lastModifiedDate:                   self::int($data, 'lastModifiedDate'),
            amount:                             self::strOrNull($data, 'amount'),
            amountCostsOfMonetaryTraffic:       self::strOrNull($data, 'amountCostsOfMonetaryTraffic'),
            bankAccountId:                      self::strOrNull($data, 'bankAccountId'),
            cleared:                            self::bool($data, 'cleared'),
            currencyId:                         self::strOrNull($data, 'currencyId'),
            description:                        self::strOrNull($data, 'description'),
            effectiveDate:                      self::intOrNull($data, 'effectiveDate'),
            paymentType:                        self::strOrNull($data, 'paymentType'),
            paymentMethodId:                    self::strOrNull($data, 'paymentMethodId'),
            partyId:                            self::strOrNull($data, 'partyId'),
            createdById:                        self::strOrNull($data, 'createdById'),
            origin:                             self::strOrNull($data, 'origin'),
            externalRecordNumber:               self::strOrNull($data, 'externalRecordNumber'),
            ecommerceId:                        self::strOrNull($data, 'ecommerceId'),
            additionalEcommerceId:              self::strOrNull($data, 'additionalEcommerceId'),
            externalConnectionId:               self::strOrNull($data, 'externalConnectionId'),
            accountForCostsOfMonetaryTrafficId: self::strOrNull($data, 'accountForCostsOfMonetaryTrafficId'),
            accountForDunningFeeId:             self::strOrNull($data, 'accountForDunningFeeId'),
            paymentToleranceAccountId:          self::strOrNull($data, 'paymentToleranceAccountId'),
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
