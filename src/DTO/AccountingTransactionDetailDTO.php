<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

/**
 * One posting line of an accounting transaction.
 *
 * Read as part of a transaction; the API has no endpoint of its own for it.
 *
 * @see \miralsoft\weclapp\api\DTO\AccountingTransactionDTO
 */
final class AccountingTransactionDetailDTO extends AbstractDTO
{
    /**
     * @param string      $accountId    ID of the ledger account the line posts to.
     * @param string|null $amount       The amount of the line, as a decimal string.
     * @param string|null $debitCredit  "DEBIT" or "CREDIT".
     * @param string|null $description  Line text, where one was entered.
     * @param string|null $costCenterId ID of the cost centre the line is charged to.
     * @param string|null $taxId        ID of the tax rate applied to the line.
     */
    public function __construct(
        public readonly string $accountId,
        public readonly ?string $amount,
        public readonly ?string $debitCredit,
        public readonly ?string $description,
        public readonly ?string $costCenterId,
        public readonly ?string $taxId,
    ) {
    }

    /**
     * Create a AccountingTransactionDetailDTO from a raw weclapp API response array.
     *
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): static
    {
        return new static(
            accountId:    self::str($data, 'accountId'),
            amount:       self::strOrNull($data, 'amount'),
            debitCredit:  self::strOrNull($data, 'debitCredit'),
            description:  self::strOrNull($data, 'description'),
            costCenterId: self::strOrNull($data, 'costCenterId'),
            taxId:        self::strOrNull($data, 'taxId'),
        );
    }
}
