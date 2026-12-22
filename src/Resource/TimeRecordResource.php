<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\TimeRecordDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `timeRecord` entity.
 *
 * Time booked by a user on a task, a ticket or an order.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/timeRecord
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\TimeRecordDTO>
 */
class TimeRecordResource extends AbstractResource
{
    protected string $endpoint = 'timeRecord';
    protected string $dtoClass = TimeRecordDTO::class;

    /** Sensitive records: never written to the cache. */
    protected bool $cacheable = false;

    /**
     * Every time record of one user.
     *
     * @return list<TimeRecordDTO>
     *
     * @throws WeclappApiException
     */
    public function findByUserId(string $userId): array
    {
        /** @var list<TimeRecordDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('userId', $userId));
    }

    /**
     * Every time record on one task.
     *
     * @return list<TimeRecordDTO>
     *
     * @throws WeclappApiException
     */
    public function findByTaskId(string $taskId): array
    {
        /** @var list<TimeRecordDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('taskId', $taskId));
    }

    /**
     * Every time record on one ticket.
     *
     * @return list<TimeRecordDTO>
     *
     * @throws WeclappApiException
     */
    public function findByTicketId(string $ticketId): array
    {
        /** @var list<TimeRecordDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('ticketId', $ticketId));
    }

    /**
     * Every time record on one sales order.
     *
     * @return list<TimeRecordDTO>
     *
     * @throws WeclappApiException
     */
    public function findBySalesOrderId(string $salesOrderId): array
    {
        /** @var list<TimeRecordDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('salesOrderId', $salesOrderId));
    }
}
