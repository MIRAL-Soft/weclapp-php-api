<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * One `performanceRecordItem`, read as part of a `performanceRecord`.
 *
 * Mapped from the specification alone: the reference tenant holds no record that carries one.
 *
 * @see \miralsoft\weclapp\api\DTO\PerformanceRecordDTO
 */
final class PerformanceRecordItemDTO extends AbstractDTO
{
    /**
     * @param string                   $id                 Internal weclapp ID (readOnly).
     * @param string                   $version            Optimistic locking version string (readOnly).
     * @param int                      $createdDate        Creation timestamp in epoch milliseconds (readOnly).
     * @param int                      $lastModifiedDate   Last modification timestamp in epoch milliseconds
     *                                                     (readOnly).
     * @param string|null              $articleId          Article, as the ID of an `article` record.
     * @param string|null              $note               Note.
     * @param int|null                 $positionNumber     Position number.
     * @param string|null              $quantity           Quantity, as a decimal string.
     * @param string|null              $description        Description, which may contain HTML.
     * @param bool|null                $descriptionFixed   Description fixed.
     * @param string|null              $itemType           Item type: "DEFAULT", "FREE_TEXT", "SAMPLE", "SERVICE" or
     *                                                     "SERVICE_QUOTA".
     * @param bool|null                $manualQuantity     Manual quantity.
     * @param string|null              $parentItemId       ID of the parent item.
     * @param string|null              $title              Title.
     * @param string|null              $unitId             Unit, as the ID of a `unit` record.
     * @param bool                     $addPageBreakBefore Add page break before.
     * @param string|null              $groupName          Group name.
     * @param string|null              $invoicingType      Invoicing type: "EFFORT" or "FIXED_PRICE" (readOnly).
     * @param string|null              $orderItemId        ID of the order item.
     * @param int|null                 $servicePeriodFrom  Service period from, in epoch milliseconds.
     * @param int|null                 $servicePeriodTo    Service period to, in epoch milliseconds.
     * @param list<array>              $tasks              Tasks (`task`), as bare id references.
     * @param list<array>              $timeRecords        Time records (`timeRecord`), as bare id references.
     * @param list<CustomAttributeDTO> $customAttributes   Custom attributes.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly ?string $articleId,
        public readonly ?string $note,
        public readonly ?int $positionNumber,
        public readonly ?string $quantity,
        public readonly ?string $description,
        public readonly ?bool $descriptionFixed,
        public readonly ?string $itemType,
        public readonly ?bool $manualQuantity,
        public readonly ?string $parentItemId,
        public readonly ?string $title,
        public readonly ?string $unitId,
        public readonly bool $addPageBreakBefore,
        public readonly ?string $groupName,
        public readonly ?string $invoicingType,
        public readonly ?string $orderItemId,
        public readonly ?int $servicePeriodFrom,
        public readonly ?int $servicePeriodTo,
        public readonly array $tasks,
        public readonly array $timeRecords,
        public readonly array $customAttributes,
    ) {
    }

    /**
     * Create a PerformanceRecordItemDTO from a raw weclapp API response array.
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
            articleId:          self::strOrNull($data, 'articleId'),
            note:               self::strOrNull($data, 'note'),
            positionNumber:     self::intOrNull($data, 'positionNumber'),
            quantity:           self::strOrNull($data, 'quantity'),
            description:        self::strOrNull($data, 'description'),
            descriptionFixed:   isset($data['descriptionFixed']) ? self::bool($data, 'descriptionFixed') : null,
            itemType:           self::strOrNull($data, 'itemType'),
            manualQuantity:     isset($data['manualQuantity']) ? self::bool($data, 'manualQuantity') : null,
            parentItemId:       self::strOrNull($data, 'parentItemId'),
            title:              self::strOrNull($data, 'title'),
            unitId:             self::strOrNull($data, 'unitId'),
            addPageBreakBefore: self::bool($data, 'addPageBreakBefore'),
            groupName:          self::strOrNull($data, 'groupName'),
            invoicingType:      self::strOrNull($data, 'invoicingType'),
            orderItemId:        self::strOrNull($data, 'orderItemId'),
            servicePeriodFrom:  self::intOrNull($data, 'servicePeriodFrom'),
            servicePeriodTo:    self::intOrNull($data, 'servicePeriodTo'),
            tasks:              self::arr($data, 'tasks'),
            timeRecords:        self::arr($data, 'timeRecords'),
            customAttributes:   array_map(
                static fn(array $item) => CustomAttributeDTO::fromArray($item),
                self::arr($data, 'customAttributes'),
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
