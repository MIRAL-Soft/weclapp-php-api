<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One `blanketSalesOrderItem`, read as part of a `blanketSalesOrder`.
 *
 * Mapped from the specification alone: the reference tenant holds no record that carries one.
 *
 * @see \miralsoft\weclapp\api\DTO\BlanketSalesOrderDTO
 */
final class BlanketSalesOrderItemDTO extends AbstractDTO
{
    /**
     * @param string      $id                  Internal weclapp ID (readOnly).
     * @param string      $version             Optimistic locking version string (readOnly).
     * @param int         $createdDate         Creation timestamp in epoch milliseconds (readOnly).
     * @param int         $lastModifiedDate    Last modification timestamp in epoch milliseconds (readOnly).
     * @param int         $orderDate           Order date, in epoch milliseconds.
     * @param string|null $orderItemId         Order item, as the ID of a `salesOrder` record (readOnly).
     * @param int|null    $plannedShippingDate Planned shipping date, in epoch milliseconds.
     * @param int         $positionNumber      Position number.
     * @param string|null $releasedQuantity    Released quantity, as a decimal string.
     * @param int|null    $servicePeriodFrom   Service period from, in epoch milliseconds.
     * @param int|null    $servicePeriodTo     Service period to, in epoch milliseconds.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly int $orderDate,
        public readonly ?string $orderItemId,
        public readonly ?int $plannedShippingDate,
        public readonly int $positionNumber,
        public readonly ?string $releasedQuantity,
        public readonly ?int $servicePeriodFrom,
        public readonly ?int $servicePeriodTo,
    ) {
    }

    /**
     * Create a BlanketSalesOrderItemDTO from a raw weclapp API response array.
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
            orderDate:           self::int($data, 'orderDate'),
            orderItemId:         self::strOrNull($data, 'orderItemId'),
            plannedShippingDate: self::intOrNull($data, 'plannedShippingDate'),
            positionNumber:      self::int($data, 'positionNumber'),
            releasedQuantity:    self::strOrNull($data, 'releasedQuantity'),
            servicePeriodFrom:   self::intOrNull($data, 'servicePeriodFrom'),
            servicePeriodTo:     self::intOrNull($data, 'servicePeriodTo'),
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
     * Returns $orderDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getOrderDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['orderDate' => $this->orderDate], 'orderDate');
    }

    /**
     * Returns $plannedShippingDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getPlannedShippingDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['plannedShippingDate' => $this->plannedShippingDate], 'plannedShippingDate');
    }

    /**
     * Returns $servicePeriodFrom as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getServicePeriodFrom(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['servicePeriodFrom' => $this->servicePeriodFrom], 'servicePeriodFrom');
    }

    /**
     * Returns $servicePeriodTo as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getServicePeriodTo(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['servicePeriodTo' => $this->servicePeriodTo], 'servicePeriodTo');
    }
}
