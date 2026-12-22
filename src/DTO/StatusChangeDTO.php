<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One change of status of a record: the status, when it was set and by whom.
 *
 * Shared by the entities added in 2.2.0 that carry a status history of exactly these three fields.
 *
 * Mapped from the specification alone: the reference tenant holds no record that carries one.
 *
 * @see \miralsoft\weclapp\api\DTO\BlanketSalesOrderDTO
 * @see \miralsoft\weclapp\api\DTO\PerformanceRecordDTO
 * @see \miralsoft\weclapp\api\DTO\PurchaseInvoiceDTO
 * @see \miralsoft\weclapp\api\DTO\ServiceQuotaDTO
 */
final class StatusChangeDTO extends AbstractDTO
{
    /**
     * @param string|null $status     The status, one of the values of the parent's own status field (readOnly).
     * @param int         $statusDate Status date, in epoch milliseconds (readOnly).
     * @param string|null $userId     User, as the ID of a `user` record (readOnly).
     */
    public function __construct(
        public readonly ?string $status,
        public readonly int $statusDate,
        public readonly ?string $userId,
    ) {
    }

    /**
     * Create a StatusChangeDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            status:     self::strOrNull($data, 'status'),
            statusDate: self::int($data, 'statusDate'),
            userId:     self::strOrNull($data, 'userId'),
        );
    }

    /**
     * Returns $statusDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getStatusDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['statusDate' => $this->statusDate], 'statusDate');
    }
}
