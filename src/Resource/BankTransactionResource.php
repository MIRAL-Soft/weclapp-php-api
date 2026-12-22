<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\BankTransactionDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `bankTransaction` entity.
 *
 * The movements on the tenant's bank accounts, as the bank delivered them.
 *
 * The specification lists no create or update operation for it. The inherited
 * methods still exist and pass on whatever the API answers.
 *
 * Endpoint: /api/v2/bankTransaction
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\BankTransactionDTO>
 */
class BankTransactionResource extends AbstractResource
{
    protected string $endpoint = 'bankTransaction';
    protected string $dtoClass = BankTransactionDTO::class;

    /** Sensitive records: never written to the cache. */
    protected bool $cacheable = false;

    /**
     * Every movement on one bank account, newest first.
     *
     * @return list<BankTransactionDTO>
     *
     * @throws WeclappApiException
     */
    public function findByBankAccountId(string $bankAccountId): array
    {
        /** @var list<BankTransactionDTO> */
        return $this->listAll(
            QueryBuilder::new()->filterEq('bankAccountId', $bankAccountId)->sort('effectiveDate', 'desc')
        );
    }
}
