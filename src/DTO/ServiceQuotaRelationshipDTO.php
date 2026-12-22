<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One `serviceQuotaRelationship`, read as part of a `serviceQuota`.
 *
 * Mapped from the specification alone: the reference tenant holds no record that carries one.
 *
 * @see \miralsoft\weclapp\api\DTO\ServiceQuotaDTO
 */
final class ServiceQuotaRelationshipDTO extends AbstractDTO
{
    /**
     * @param int         $quantity              Quantity (readOnly).
     * @param string|null $salesOrderItemId      ID of the sales order item (readOnly).
     * @param int         $servicePeriodFromDate Service period from date, in epoch milliseconds (readOnly).
     * @param int         $servicePeriodToDate   Service period to date, in epoch milliseconds (readOnly).
     * @param string      $serviceQuotaId        Service quota, as the ID of a `serviceQuota` record (readOnly).
     */
    public function __construct(
        public readonly int $quantity,
        public readonly ?string $salesOrderItemId,
        public readonly int $servicePeriodFromDate,
        public readonly int $servicePeriodToDate,
        public readonly string $serviceQuotaId,
    ) {
    }

    /**
     * Create a ServiceQuotaRelationshipDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            quantity:              self::int($data, 'quantity'),
            salesOrderItemId:      self::strOrNull($data, 'salesOrderItemId'),
            servicePeriodFromDate: self::int($data, 'servicePeriodFromDate'),
            servicePeriodToDate:   self::int($data, 'servicePeriodToDate'),
            serviceQuotaId:        self::str($data, 'serviceQuotaId'),
        );
    }

    /**
     * Returns $servicePeriodFromDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getServicePeriodFromDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(
            ['servicePeriodFromDate' => $this->servicePeriodFromDate],
            'servicePeriodFromDate',
        );
    }

    /**
     * Returns $servicePeriodToDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getServicePeriodToDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['servicePeriodToDate' => $this->servicePeriodToDate], 'servicePeriodToDate');
    }
}
