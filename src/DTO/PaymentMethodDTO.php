<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A way a document can be paid, with its discount and posting rules.
 *
 * Endpoint: /api/v2/paymentMethod
 *
 * Fields marked as not populated in the reference tenant exist in the specification but were
 * absent from every record read while this DTO was written. They are mapped all the same.
 *
 * @see \miralsoft\weclapp\api\Resource\PaymentMethodResource
 */
final class PaymentMethodDTO extends AbstractDTO
{
    /**
     * @param string      $id                             Internal weclapp ID (readOnly).
     * @param string      $version                        Optimistic locking version string (readOnly).
     * @param int         $createdDate                    Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate               Last modification timestamp in epoch milliseconds (readOnly).
     * @param string      $name                           The method as it is shown in the user interface, e.g.
                                                          "Lastschrift".
     * @param string|null $type                           "BANK" or "CASH".
     * @param string|null $documentText                   Text printed on documents paid this way.
     * @param string|null $discountPercentage             Discount granted for this method, as a decimal string.
     * @param string|null $discountValue                  Fixed discount amount. Not populated on any record in the
                                                          reference tenant.
     * @param string|null $clearingAccountId              ID of the clearing account. Not populated on any record in the
                                                          reference tenant.
     * @param string|null $reference                      External reference. Not populated on any record in the
                                                          reference tenant.
     * @param bool        $autoClearingAccountTransaction Whether a clearing transaction is booked automatically.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $name,
        public readonly ?string $type,
        public readonly ?string $documentText,
        public readonly ?string $discountPercentage,
        public readonly ?string $discountValue,
        public readonly ?string $clearingAccountId,
        public readonly ?string $reference,
        public readonly bool $autoClearingAccountTransaction,
    ) {
    }

    /**
     * Create a PaymentMethodDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                             self::str($data, 'id'),
            version:                        self::str($data, 'version'),
            createdDate:                    self::int($data, 'createdDate'),
            lastModifiedDate:               self::int($data, 'lastModifiedDate'),
            name:                           self::str($data, 'name'),
            type:                           self::strOrNull($data, 'type'),
            documentText:                   self::strOrNull($data, 'documentText'),
            discountPercentage:             self::strOrNull($data, 'discountPercentage'),
            discountValue:                  self::strOrNull($data, 'discountValue'),
            clearingAccountId:              self::strOrNull($data, 'clearingAccountId'),
            reference:                      self::strOrNull($data, 'reference'),
            autoClearingAccountTransaction: self::bool($data, 'autoClearingAccountTransaction'),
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
