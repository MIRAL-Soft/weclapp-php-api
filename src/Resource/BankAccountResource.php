<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\BankAccountDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `bankAccount` entity.
 *
 * The tenant's own bank accounts: the ones money arrives in and leaves from. Not to be
 * confused with the bank details a party carries, which travel inside the party record.
 *
 * Endpoint: /api/v2/bankAccount
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\BankAccountDTO>
 */
class BankAccountResource extends AbstractResource
{
    protected string $endpoint = 'bankAccount';
    protected string $dtoClass = BankAccountDTO::class;

    /** Sensitive records: never written to the cache. */
    protected bool $cacheable = false;

    /**
     * The account marked as primary, or null when none is.
     *
     * @throws WeclappApiException
     */
    public function findPrimary(): ?BankAccountDTO
    {
        $result = $this->list(QueryBuilder::new()->filterEq('primary', 'true')->pageSize(1));

        /** @var BankAccountDTO|null */
        return $result->items[0] ?? null;
    }
}
