<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\CostCenterDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `costCenter` entity.
 *
 * A cost center.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/costCenter
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\CostCenterDTO>
 */
class CostCenterResource extends AbstractResource
{
    protected string $endpoint = 'costCenter';
    protected string $dtoClass = CostCenterDTO::class;

    /**
     * The cost center with one number, or null when there is none.
     *
     * @throws WeclappApiException
     */
    public function findByNumber(string $number): ?CostCenterDTO
    {
        $result = $this->list(QueryBuilder::new()->filterEq('costCenterNumber', $number)->pageSize(1));

        /** @var CostCenterDTO|null */
        return $result->items[0] ?? null;
    }
}
