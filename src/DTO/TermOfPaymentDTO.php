<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A payment term: when a document falls due and what discount applies.
 *
 * Endpoint: /api/v2/termOfPayment
 *
 * Fields marked as not populated in the reference tenant exist in the specification but were
 * absent from every record read while this DTO was written. They are mapped all the same.
 *
 * @see \miralsoft\weclapp\api\Resource\TermOfPaymentResource
 */
final class TermOfPaymentDTO extends AbstractDTO
{
    /**
     * @param string      $id                       Internal weclapp ID (readOnly).
     * @param string      $version                  Optimistic locking version string (readOnly).
     * @param int         $createdDate              Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate         Last modification timestamp in epoch milliseconds (readOnly).
     * @param string      $name                     The term as it is shown in the user interface, e.g. "14 Tage netto".
     * @param string|null $description              Longer description of the term.
     * @param bool        $active                   Whether the term can still be chosen.
     * @param string|null $dueDateOption            How the due date is derived: "IMMEDIATE", "PERIOD", "FIX" or
                                                    "END_OF_MONTH".
     * @param int|null    $numberOfDays             Days until due, for "PERIOD". Not populated on any record in the
                                                    reference tenant.
     * @param int|null    $fixedDay                 Day of month, for "FIX". Not populated on any record in the
                                                    reference tenant.
     * @param int|null    $validFrom                Start of validity in epoch milliseconds. Not populated in the
                                                    reference tenant.
     * @param int|null    $validTo                  End of validity in epoch milliseconds. Not populated in the
                                                    reference tenant.
     * @param int|null    $datevTermOfPaymentNumber DATEV number. Not populated on any record in the reference tenant.
     * @param string|null $reference                External reference. Not populated on any record in the reference
                                                    tenant.
     * @param list<array> $conditions               Discount conditions as raw arrays: days and percentage per step.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $name,
        public readonly ?string $description,
        public readonly bool $active,
        public readonly ?string $dueDateOption,
        public readonly ?int $numberOfDays,
        public readonly ?int $fixedDay,
        public readonly ?int $validFrom,
        public readonly ?int $validTo,
        public readonly ?int $datevTermOfPaymentNumber,
        public readonly ?string $reference,
        public readonly array $conditions,
    ) {
    }

    /**
     * Create a TermOfPaymentDTO from a raw weclapp API response array.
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
            description:              self::strOrNull($data, 'description'),
            active:                   self::bool($data, 'active'),
            dueDateOption:            self::strOrNull($data, 'dueDateOption'),
            numberOfDays:             self::intOrNull($data, 'numberOfDays'),
            fixedDay:                 self::intOrNull($data, 'fixedDay'),
            validFrom:                self::intOrNull($data, 'validFrom'),
            validTo:                  self::intOrNull($data, 'validTo'),
            datevTermOfPaymentNumber: self::intOrNull($data, 'datevTermOfPaymentNumber'),
            reference:                self::strOrNull($data, 'reference'),
            conditions:               self::arr($data, 'conditions'),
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
     * Returns $validFrom as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getValidFrom(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['validFrom' => $this->validFrom], 'validFrom');
    }

    /**
     * Returns $validTo as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getValidTo(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['validTo' => $this->validTo], 'validTo');
    }
}
