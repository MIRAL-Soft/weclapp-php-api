<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\OpportunityDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `opportunity` entity.
 *
 * A sales opportunity on its way through the pipeline.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/opportunity
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\OpportunityDTO>
 */
class OpportunityResource extends AbstractResource
{
    protected string $endpoint = 'opportunity';
    protected string $dtoClass = OpportunityDTO::class;

    /**
     * Every opportunity with one customer.
     *
     * @return list<OpportunityDTO>
     *
     * @throws WeclappApiException
     */
    public function findByCustomerId(string $customerId): array
    {
        /** @var list<OpportunityDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('customerId', $customerId));
    }

    /**
     * Every opportunity in one sales stage.
     *
     * @return list<OpportunityDTO>
     *
     * @throws WeclappApiException
     */
    public function findBySalesStageId(string $salesStageId): array
    {
        /** @var list<OpportunityDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('salesStageId', $salesStageId));
    }

    /**
     * The opportunity with one number, or null when there is none.
     *
     * @throws WeclappApiException
     */
    public function findByNumber(string $number): ?OpportunityDTO
    {
        $result = $this->list(QueryBuilder::new()->filterEq('opportunityNumber', $number)->pageSize(1));

        /** @var OpportunityDTO|null */
        return $result->items[0] ?? null;
    }
}
