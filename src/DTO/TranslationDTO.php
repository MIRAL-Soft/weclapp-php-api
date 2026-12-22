<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

use DateTimeImmutable;

/**
 * A translatable phrase and its wording in every locale the tenant maintains.
 *
 * Endpoint: /api/v2/translation
 *
 * @see \miralsoft\weclapp\api\Resource\TranslationResource
 * @see \miralsoft\weclapp\api\DTO\TranslationValueDTO
 */
final class TranslationDTO extends AbstractDTO
{
    /**
     * @param string                    $id               Internal weclapp ID (readOnly).
     * @param string                    $version          Optimistic locking version string (readOnly).
     * @param int                       $createdDate      Creation timestamp in epoch milliseconds (readOnly).
     * @param int                       $lastModifiedDate Last modification timestamp in epoch milliseconds (readOnly).
     * @param string                    $key              The key the phrase is looked up by, e.g. "ex store".
     * @param list<TranslationValueDTO> $values           One entry per locale, in the order the API returns them.
     */
    public function __construct(
        public readonly string $id,
        public readonly string $version,
        public readonly int $createdDate,
        public readonly int $lastModifiedDate,
        public readonly string $key,
        public readonly array $values,
    ) {
    }

    /**
     * Create a TranslationDTO from a raw weclapp API response array.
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
            key:              self::str($data, 'key'),
            values:           array_map(
                static fn(array $item) => TranslationValueDTO::fromArray($item),
                self::arr($data, 'values'),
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
}
