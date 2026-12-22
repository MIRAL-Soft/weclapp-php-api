<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\CostTypeDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `costType` entity.
 *
 * A cost type.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/costType
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\CostTypeDTO>
 */
class CostTypeResource extends AbstractResource
{
    protected string $endpoint = 'costType';
    protected string $dtoClass = CostTypeDTO::class;

    /**
     * The cost type of one name, or null when there is none.
     *
     * @throws WeclappApiException
     */
    public function findByName(string $name): ?CostTypeDTO
    {
        $result = $this->list(QueryBuilder::new()->filterEq('name', $name)->pageSize(1));

        /** @var CostTypeDTO|null */
        return $result->items[0] ?? null;
    }
}
