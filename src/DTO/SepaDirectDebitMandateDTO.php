<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A SEPA direct debit mandate.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/sepaDirectDebitMandate
 *
 * @see \miralsoft\weclapp\api\Resource\SepaDirectDebitMandateResource
 */
final class SepaDirectDebitMandateDTO extends AbstractDTO
{
    /**
     * @param string      $id                 Internal weclapp ID (readOnly).
     * @param string      $version            Optimistic locking version string (readOnly).
     * @param int         $createdDate        Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate   Last modification timestamp in epoch milliseconds (readOnly).
     * @param string|null $bankAccountId      Bank account, as the ID of a `bankAccount` record.
     * @param int|null    $cancellationDate   Cancellation date, in epoch milliseconds.
     * @param string|null $description        Description.
     * @param bool        $firstDebit         First debit.
     * @param string|null $mandateReference   Mandate reference.
     * @param string|null $partyBankAccountId ID of the party bank account.
     * @param string|null $runtime            Runtime: "ONE_OFF_MANDATE" or "RECURRING_MANDATE".
     * @param int|null    $signatureDate      Signature date, in epoch milliseconds.
     * @param string|null $type               Type: "B2B" or "CORE".
     * @param bool|null   $valid              Valid (readOnly).
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $bankAccountId,
        public readonly ?int $cancellationDate,
        public readonly ?string $description,
        public readonly bool $firstDebit,
        public readonly ?string $mandateReference,
        public readonly ?string $partyBankAccountId,
        public readonly ?string $runtime,
        public readonly ?int $signatureDate,
        public readonly ?string $type,
        public readonly ?bool $valid,
    ) {
    }

    /**
     * Create a SepaDirectDebitMandateDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                 self::str($data, 'id'),
            version:            self::str($data, 'version'),
            createdDate:        self::int($data, 'createdDate'),
            lastModifiedDate:   self::int($data, 'lastModifiedDate'),
            bankAccountId:      self::strOrNull($data, 'bankAccountId'),
            cancellationDate:   self::intOrNull($data, 'cancellationDate'),
            description:        self::strOrNull($data, 'description'),
            firstDebit:         self::bool($data, 'firstDebit'),
            mandateReference:   self::strOrNull($data, 'mandateReference'),
            partyBankAccountId: self::strOrNull($data, 'partyBankAccountId'),
            runtime:            self::strOrNull($data, 'runtime'),
            signatureDate:      self::intOrNull($data, 'signatureDate'),
            type:               self::strOrNull($data, 'type'),
            valid:              isset($data['valid']) ? self::bool($data, 'valid') : null,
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
     * Returns $cancellationDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getCancellationDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['cancellationDate' => $this->cancellationDate], 'cancellationDate');
    }

    /**
     * Returns $signatureDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getSignatureDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['signatureDate' => $this->signatureDate], 'signatureDate');
    }
}
