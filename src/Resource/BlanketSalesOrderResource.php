<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\BlanketSalesOrderDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `blanketSalesOrder` entity.
 *
 * A blanket order for one article, released in parts.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/blanketSalesOrder
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\BlanketSalesOrderDTO>
 */
class BlanketSalesOrderResource extends AbstractResource
{
    protected string $endpoint = 'blanketSalesOrder';
    protected string $dtoClass = BlanketSalesOrderDTO::class;

    /**
     * Every blanket order of one customer.
     *
     * @return list<BlanketSalesOrderDTO>
     *
     * @throws WeclappApiException
     */
    public function findByCustomerId(string $customerId): array
    {
        /** @var list<BlanketSalesOrderDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('customerId', $customerId));
    }

    /**
     * The blanket order with one number, or null when there is none.
     *
     * @throws WeclappApiException
     */
    public function findByNumber(string $number): ?BlanketSalesOrderDTO
    {
        $result = $this->list(QueryBuilder::new()->filterEq('blanketSalesOrderNumber', $number)->pageSize(1));

        /** @var BlanketSalesOrderDTO|null */
        return $result->items[0] ?? null;
    }
}
