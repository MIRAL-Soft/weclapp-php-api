<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\AccountingTransactionDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `accountingTransaction` entity.
 *
 * The journal: every posting weclapp made, each with its debit and credit lines.
 *
 * The specification lists no create, update or delete operation for it. The inherited
 * methods still exist and pass on whatever the API answers.
 *
 * Endpoint: /api/v2/accountingTransaction
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\AccountingTransactionDTO>
 */
class AccountingTransactionResource extends AbstractResource
{
    protected string $endpoint = 'accountingTransaction';
    protected string $dtoClass = AccountingTransactionDTO::class;

    /**
     * The transaction carrying one transaction number, or null when there is none.
     *
     * @throws WeclappApiException
     */
    public function findByTransactionNumber(string $transactionNumber): ?AccountingTransactionDTO
    {
        $result = $this->list(
            QueryBuilder::new()->filterEq('transactionNumber', $transactionNumber)->pageSize(1)
        );

        /** @var AccountingTransactionDTO|null */
        return $result->items[0] ?? null;
    }
}
