<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\PerformanceRecordDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `performanceRecord` entity.
 *
 * A record of work performed for a customer.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/performanceRecord
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\PerformanceRecordDTO>
 */
class PerformanceRecordResource extends AbstractResource
{
    protected string $endpoint = 'performanceRecord';
    protected string $dtoClass = PerformanceRecordDTO::class;

    /**
     * Every performance record of one customer.
     *
     * @return list<PerformanceRecordDTO>
     *
     * @throws WeclappApiException
     */
    public function findByCustomerId(string $customerId): array
    {
        /** @var list<PerformanceRecordDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('customerId', $customerId));
    }

    /**
     * Every performance record of one sales order.
     *
     * @return list<PerformanceRecordDTO>
     *
     * @throws WeclappApiException
     */
    public function findBySalesOrderId(string $salesOrderId): array
    {
        /** @var list<PerformanceRecordDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('salesOrderId', $salesOrderId));
    }
}
