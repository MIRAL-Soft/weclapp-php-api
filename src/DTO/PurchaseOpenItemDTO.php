<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A payable, with what is still outstanding on it.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/purchaseOpenItem
 *
 * @see \miralsoft\weclapp\api\Resource\PurchaseOpenItemResource
 */
final class PurchaseOpenItemDTO extends AbstractDTO
{
    /**
     * @param string                      $id                  Internal weclapp ID (readOnly).
     * @param string                      $version             Optimistic locking version string (readOnly).
     * @param int                         $createdDate         Creation timestamp in epoch milliseconds (readOnly).
     * @param int                         $lastModifiedDate    Last modification timestamp in epoch milliseconds
     *                                                         (readOnly).
     * @param string|null                 $amount              Amount, as a decimal string.
     * @param string|null                 $amountDiscount      Amount discount, as a decimal string.
     * @param string|null                 $amountOpen          Amount open, as a decimal string.
     * @param string|null                 $amountPaid          Amount paid, as a decimal string.
     * @param int|null                    $clearanceDate       Clearance date, in epoch milliseconds.
     * @param bool                        $cleared             Cleared.
     * @param string                      $openItemNumber      Open item number.
     * @param string|null                 $openItemType        Open item type: one of the 18 values the schema lists,
     *                                                         e.g. "CREDITOR".
     * @param list<PaymentApplicationDTO> $paymentApplications Payment applications.
     * @param string|null                 $purchaseInvoiceId   Purchase invoice, as the ID of a `purchaseInvoice`
     *                                                         record (readOnly).
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $amount,
        public readonly ?string $amountDiscount,
        public readonly ?string $amountOpen,
        public readonly ?string $amountPaid,
        public readonly ?int $clearanceDate,
        public readonly bool $cleared,
        public readonly string $openItemNumber,
        public readonly ?string $openItemType,
        public readonly array $paymentApplications,
        public readonly ?string $purchaseInvoiceId,
    ) {
    }

    /**
     * Create a PurchaseOpenItemDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            id:                  self::str($data, 'id'),
            version:             self::str($data, 'version'),
            createdDate:         self::int($data, 'createdDate'),
            lastModifiedDate:    self::int($data, 'lastModifiedDate'),
            amount:              self::strOrNull($data, 'amount'),
            amountDiscount:      self::strOrNull($data, 'amountDiscount'),
            amountOpen:          self::strOrNull($data, 'amountOpen'),
            amountPaid:          self::strOrNull($data, 'amountPaid'),
            clearanceDate:       self::intOrNull($data, 'clearanceDate'),
            cleared:             self::bool($data, 'cleared'),
            openItemNumber:      self::str($data, 'openItemNumber'),
            openItemType:        self::strOrNull($data, 'openItemType'),
            paymentApplications: array_map(
                static fn(array $item) => PaymentApplicationDTO::fromArray($item),
                self::arr($data, 'paymentApplications'),
            ),
            purchaseInvoiceId:   self::strOrNull($data, 'purchaseInvoiceId'),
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
     * Returns $clearanceDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getClearanceDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['clearanceDate' => $this->clearanceDate], 'clearanceDate');
    }
}
