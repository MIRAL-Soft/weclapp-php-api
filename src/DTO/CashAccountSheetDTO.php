<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One sheet of a cash register, with the cash count behind it.
 *
 * Endpoint: /api/v2/cashAccountSheet
 *
 * @see \miralsoft\weclapp\api\Resource\CashAccountSheetResource
 * @see \miralsoft\weclapp\api\DTO\CashAccountCashCountItemDTO
 */
final class CashAccountSheetDTO extends AbstractDTO
{
    /**
     * @param string                            $id                 Internal weclapp ID (readOnly).
     * @param string                            $version            Optimistic locking version string (readOnly).
     * @param int                               $createdDate        Creation timestamp in epoch milliseconds (readOnly).
     * @param int                               $lastModifiedDate   Last modification timestamp in epoch milliseconds
     *                                                              (readOnly).
     * @param string                            $cashAccountId      ID of the register the sheet belongs to.
     * @param int                               $sheetNumber        Position of the sheet within the register, counting
     *                                                              from 1.
     * @param bool                              $closed             Whether the sheet has been closed.
     * @param string|null                       $openingBalance     Balance the sheet started from, as a decimal string
     *                                                              (readOnly).
     * @param string|null                       $closingBalance     Balance the sheet ended on, as a decimal string
     *                                                              (readOnly).
     * @param string|null                       $closingExplanation Note entered when the sheet was closed.
     * @param int|null                          $openingDate        When the sheet was opened, in epoch milliseconds
     *                                                              (readOnly).
     * @param list<CashAccountCashCountItemDTO> $cashCountItems     The cash count: how many pieces of each denomination
     *                                                              the sheet records.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $cashAccountId,
        public readonly int $sheetNumber,
        public readonly bool $closed,
        public readonly ?string $openingBalance,
        public readonly ?string $closingBalance,
        public readonly ?string $closingExplanation,
        public readonly ?int $openingDate,
        public readonly array $cashCountItems,
    ) {
    }

    /**
     * Create a CashAccountSheetDTO from a raw weclapp API response array.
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
            cashAccountId:      self::str($data, 'cashAccountId'),
            sheetNumber:        self::int($data, 'sheetNumber'),
            closed:             self::bool($data, 'closed'),
            openingBalance:     self::strOrNull($data, 'openingBalance'),
            closingBalance:     self::strOrNull($data, 'closingBalance'),
            closingExplanation: self::strOrNull($data, 'closingExplanation'),
            openingDate:        self::intOrNull($data, 'openingDate'),
            cashCountItems:     array_map(
                static fn(array $item) => CashAccountCashCountItemDTO::fromArray($item),
                self::arr($data, 'cashCountItems'),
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
     * Returns $openingDate as a DateTimeImmutable object in UTC, or null when it is not set.
     */
    public function getOpeningDate(): ?DateTimeImmutable
    {
        return self::dateFromEpochMs(['openingDate' => $this->openingDate], 'openingDate');
    }
}
