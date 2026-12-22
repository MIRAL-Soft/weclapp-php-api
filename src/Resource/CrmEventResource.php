<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\CrmEventDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `crmEvent` entity.
 *
 * A logged contact with a party, such as a call or a letter.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/crmEvent
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\CrmEventDTO>
 */
class CrmEventResource extends AbstractResource
{
    protected string $endpoint = 'crmEvent';
    protected string $dtoClass = CrmEventDTO::class;

    /**
     * Every logged contact with one party.
     *
     * @return list<CrmEventDTO>
     *
     * @throws WeclappApiException
     */
    public function findByPartyId(string $partyId): array
    {
        /** @var list<CrmEventDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('partyId', $partyId));
    }

    /**
     * Every logged contact about one opportunity.
     *
     * @return list<CrmEventDTO>
     *
     * @throws WeclappApiException
     */
    public function findByOpportunityId(string $opportunityId): array
    {
        /** @var list<CrmEventDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('opportunityId', $opportunityId));
    }
}
