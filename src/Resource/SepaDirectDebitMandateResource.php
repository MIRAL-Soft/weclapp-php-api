<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\SepaDirectDebitMandateDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `sepaDirectDebitMandate` entity.
 *
 * A SEPA direct debit mandate.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/sepaDirectDebitMandate
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\SepaDirectDebitMandateDTO>
 */
class SepaDirectDebitMandateResource extends AbstractResource
{
    protected string $endpoint = 'sepaDirectDebitMandate';
    protected string $dtoClass = SepaDirectDebitMandateDTO::class;

    /** Sensitive records: never written to the cache. */
    protected bool $cacheable = false;

    /**
     * The mandate with one reference, or null when there is none.
     *
     * @throws WeclappApiException
     */
    public function findByMandateReference(string $reference): ?SepaDirectDebitMandateDTO
    {
        $result = $this->list(QueryBuilder::new()->filterEq('mandateReference', $reference)->pageSize(1));

        /** @var SepaDirectDebitMandateDTO|null */
        return $result->items[0] ?? null;
    }
}
