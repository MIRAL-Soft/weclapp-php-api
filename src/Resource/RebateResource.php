<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\RebateDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `rebate` entity.
 *
 * A rebate or surcharge, optionally limited to a customer, a channel or a period.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/rebate
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\RebateDTO>
 */
class RebateResource extends AbstractResource
{
    protected string $endpoint = 'rebate';
    protected string $dtoClass = RebateDTO::class;

    /**
     * Every rebate limited to one customer.
     *
     * @return list<RebateDTO>
     *
     * @throws WeclappApiException
     */
    public function findByCustomerId(string $customerId): array
    {
        /** @var list<RebateDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('customerId', $customerId));
    }
}
