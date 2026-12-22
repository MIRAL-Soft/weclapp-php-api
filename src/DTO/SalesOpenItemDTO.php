<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A receivable from a sales invoice, with whatever has been paid against it.
 *
 * Endpoint: /api/v2/salesOpenItem
 *
 * @see \miralsoft\weclapp\api\Resource\SalesOpenItemResource
 * @see \miralsoft\weclapp\api\DTO\PaymentApplicationDTO
 */
final class SalesOpenItemDTO extends AbstractDTO
{
    /**
     * @param string                      $id                  Internal weclapp ID (readOnly).
     * @param string                      $version             Optimistic locking version string (readOnly).
     * @param int                         $createdDate         Creation timestamp in epoch milliseconds (readOnly).
     * @param int                         $lastModifiedDate    Last modification timestamp in epoch milliseconds
     *                                                         (readOnly).
     * @param string                      $openItemNumber      The open item number, e.g. "1000".
     * @param string|null                 $openItemType        What kind of item this is, e.g. "DEBTOR" or
     *                                                         "CREDIT_NOTE_DEBITOR". The schema lists 18 of them.
     * @param string|null                 $amount              The full amount of the item, as a decimal string.
     * @param string|null                 $amountOpen          What is still outstanding, as a decimal string.
     * @param string|null                 $amountPaid          What has been paid so far, as a decimal string.
     * @param string|null                 $amountDiscount      Discount granted on payment, as a decimal string.
     * @param bool                        $cleared             Whether the item is settled.
     * @param int|null                    $clearanceDate       When it was settled, in epoch milliseconds.
     * @param string|null                 $salesInvoiceId      ID of the invoice the item belongs to (readOnly).
     * @param list<PaymentApplicationDTO> $paymentApplications The individual payments applied to this item. Empty while
     *                                                         nothing has been paid.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $openItemNumber,
        public readonly ?string $openItemType,
        public readonly ?string $amount,
        public readonly ?string $amountOpen,
        public readonly ?string $amountPaid,
        public readonly ?string $amountDiscount,
        public readonly bool $cleared,
        public readonly ?int $clearanceDate,
        public readonly ?string $salesInvoiceId,
        public readonly array $paymentApplications,
    ) {
    }

    /**
     * Create a SalesOpenItemDTO from a raw weclapp API response array.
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
            openItemNumber:      self::str($data, 'openItemNumber'),
            openItemType:        self::strOrNull($data, 'openItemType'),
            amount:              self::strOrNull($data, 'amount'),
            amountOpen:          self::strOrNull($data, 'amountOpen'),
            amountPaid:          self::strOrNull($data, 'amountPaid'),
            amountDiscount:      self::strOrNull($data, 'amountDiscount'),
            cleared:             self::bool($data, 'cleared'),
            clearanceDate:       self::intOrNull($data, 'clearanceDate'),
            salesInvoiceId:      self::strOrNull($data, 'salesInvoiceId'),
            paymentApplications: array_map(
                static fn(array $item) => PaymentApplicationDTO::fromArray($item),
                self::arr($data, 'paymentApplications'),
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
     * Returns $clearanceDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getClearanceDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['clearanceDate' => $this->clearanceDate], 'clearanceDate');
    }
}
