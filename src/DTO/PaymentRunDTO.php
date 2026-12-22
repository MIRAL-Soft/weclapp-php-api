<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A payment run with the payments it is made of.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/paymentRun
 *
 * @see \miralsoft\weclapp\api\Resource\PaymentRunResource
 */
final class PaymentRunDTO extends AbstractDTO
{
    /**
     * @param string                  $id               Internal weclapp ID (readOnly).
     * @param string                  $version          Optimistic locking version string (readOnly).
     * @param int                     $createdDate      Creation timestamp in epoch milliseconds (readOnly).
     * @param int                     $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param int                     $paymentRunDate   Payment run date, in epoch milliseconds (readOnly).
     * @param list<PaymentRunItemDTO> $paymentRunItems  Payment run items.
     * @param string|null             $paymentRunNumber Payment run number (readOnly).
     * @param string|null             $runByUserId      Run by user, as the ID of a `user` record (readOnly).
     * @param string|null             $totalAmount      Total amount, as a decimal string (readOnly).
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly int $paymentRunDate,
        public readonly array $paymentRunItems,
        public readonly ?string $paymentRunNumber,
        public readonly ?string $runByUserId,
        public readonly ?string $totalAmount,
    ) {
    }

    /**
     * Create a PaymentRunDTO from a raw weclapp API response array.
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
            paymentRunDate:   self::int($data, 'paymentRunDate'),
            paymentRunItems:  array_map(
                static fn(array $item) => PaymentRunItemDTO::fromArray($item),
                self::arr($data, 'paymentRunItems'),
            ),
            paymentRunNumber: self::strOrNull($data, 'paymentRunNumber'),
            runByUserId:      self::strOrNull($data, 'runByUserId'),
            totalAmount:      self::strOrNull($data, 'totalAmount'),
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
     * Returns $paymentRunDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getPaymentRunDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['paymentRunDate' => $this->paymentRunDate], 'paymentRunDate');
    }
}
