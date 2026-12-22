<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

/**
 * A sales channel the tenant has switched on, and the name it goes by.
 *
 * The key is what other records carry in their salesChannel field. Unlike almost every other entity
 * this one has no ID, no version and no timestamps. Confirmed against the reference tenant.
 *
 * @see \miralsoft\weclapp\api\Resource\SalesChannelResource
 */
final class SalesChannelDTO extends AbstractDTO
{
    /**
     * @param string      $key  The channel key, e.g. "NET1".
     * @param string|null $name The name the tenant gave the channel.
     */
    public function __construct(
        public readonly string $key,
        public readonly ?string $name,
    ) {
    }

    /**
     * Create a SalesChannelDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            key:  self::str($data, 'key'),
            name: self::strOrNull($data, 'name'),
        );
    }
}
