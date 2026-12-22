<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A named set of articles with quantities.
 *
 * Mapped from the specification alone. The reference tenant holds no record of this entity, so no
 * field has been confirmed against a real one. Fields the specification does not require, and all
 * decimals and enum values, read as null when absent.
 *
 * Endpoint: /api/v2/articleItemGroup
 *
 * @see \miralsoft\weclapp\api\Resource\ArticleItemGroupResource
 */
final class ArticleItemGroupDTO extends AbstractDTO
{
    /**
     * @param string                        $id               Internal weclapp ID (readOnly).
     * @param string                        $version          Optimistic locking version string (readOnly).
     * @param int                           $createdDate      Creation timestamp in epoch milliseconds (readOnly).
     * @param int                           $lastModifiedDate Last modification timestamp in epoch milliseconds
     *                                                        (readOnly).
     * @param list<ArticleItemGroupItemDTO> $items            Items.
     * @param string                        $name             Name.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly array $items,
        public readonly string $name,
    ) {
    }

    /**
     * Create a ArticleItemGroupDTO from a raw weclapp API response array.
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
            items:            array_map(
                static fn(array $item) => ArticleItemGroupItemDTO::fromArray($item),
                self::arr($data, 'items'),
            ),
            name:             self::str($data, 'name'),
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
