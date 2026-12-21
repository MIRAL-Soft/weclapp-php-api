<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\LedgerAccountDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `ledgerAccount` entity.
 *
 * The chart of accounts. Taxes, bank accounts, cash registers and posting lines all
 * reference these by ID, so this is the table that turns such an ID into an account number.
 *
 * Endpoint: /api/v2/ledgerAccount
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\LedgerAccountDTO>
 */
class LedgerAccountResource extends AbstractResource
{
    protected string $endpoint = 'ledgerAccount';
    protected string $dtoClass = LedgerAccountDTO::class;

    /**
     * The account carrying one account number, or null when the tenant has no such account.
     *
     * The number is the natural key of the chart of accounts and is unique within a tenant.
     *
     * @throws WeclappApiException
     *
     * @example
     * $account = $client->ledgerAccounts()->findByAccountNumber('4970');
     */
    public function findByAccountNumber(string $accountNumber): ?LedgerAccountDTO
    {
        $result = $this->list(QueryBuilder::new()->filterEq('accountNumber', $accountNumber)->pageSize(1));

        /** @var LedgerAccountDTO|null */
        return $result->items[0] ?? null;
    }
}
