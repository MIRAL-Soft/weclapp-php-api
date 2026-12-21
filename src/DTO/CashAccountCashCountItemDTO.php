<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

/**
 * One denomination of a cash count.
 *
 * Read as part of a cash account sheet; the API has no endpoint of its own for it.
 *
 * @see \miralsoft\weclapp\api\DTO\CashAccountSheetDTO
 */
final class CashAccountCashCountItemDTO extends AbstractDTO
{
    /**
     * @param int         $quantity How many pieces of this denomination were counted.
     * @param string|null $value    The denomination itself, as a decimal string, e.g. "0.05" or "50".
     */
    public function __construct(
        public readonly int $quantity,
        public readonly ?string $value,
    ) {
    }

    /**
     * Create a CashAccountCashCountItemDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            quantity: self::int($data, 'quantity'),
            value:    self::strOrNull($data, 'value'),
        );
    }
}
