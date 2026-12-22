<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One `purchaseInvoiceItemRelationship`, read as part of a `purchaseInvoiceItem`.
 *
 * Mapped from the specification alone: the reference tenant holds no record that carries one.
 *
 * @see \miralsoft\weclapp\api\DTO\PurchaseInvoiceItemDTO
 */
final class PurchaseInvoiceItemRelationshipDTO extends AbstractDTO
{
    /**
     * @param string      $id                  Internal weclapp ID (readOnly).
     * @param string      $version             Optimistic locking version string (readOnly).
     * @param int         $createdDate         Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate    Last modification timestamp in epoch milliseconds (readOnly).
     * @param string|null $incomingGoodsItemId ID of the incoming goods item.
     * @param string|null $purchaseOrderItemId ID of the purchase order item.
     * @param string|null $quantity            Quantity, as a decimal string.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $incomingGoodsItemId,
        public readonly ?string $purchaseOrderItemId,
        public readonly ?string $quantity,
    ) {
    }

    /**
     * Create a PurchaseInvoiceItemRelationshipDTO from a raw weclapp API response array.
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
            incomingGoodsItemId: self::strOrNull($data, 'incomingGoodsItemId'),
            purchaseOrderItemId: self::strOrNull($data, 'purchaseOrderItemId'),
            quantity:            self::strOrNull($data, 'quantity'),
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
