<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\TaskDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `task` entity.
 *
 * A task, with its assignees and what it refers to.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/task
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\TaskDTO>
 */
class TaskResource extends AbstractResource
{
    protected string $endpoint = 'task';
    protected string $dtoClass = TaskDTO::class;

    /**
     * Every task assigned to one user.
     *
     * @return list<TaskDTO>
     *
     * @throws WeclappApiException
     */
    public function findByAssignee(string $userId): array
    {
        /** @var list<TaskDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('assignees.userId', $userId));
    }

    /**
     * Every task for one customer.
     *
     * @return list<TaskDTO>
     *
     * @throws WeclappApiException
     */
    public function findByCustomerId(string $customerId): array
    {
        /** @var list<TaskDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('customerId', $customerId));
    }

    /**
     * Every task belonging to one ticket.
     *
     * @return list<TaskDTO>
     *
     * @throws WeclappApiException
     */
    public function findByTicketId(string $ticketId): array
    {
        /** @var list<TaskDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('ticketId', $ticketId));
    }

    /**
     * The tasks directly below one task.
     *
     * @return list<TaskDTO>
     *
     * @throws WeclappApiException
     */
    public function findSubtasks(string $taskId): array
    {
        /** @var list<TaskDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('parentTaskId', $taskId));
    }
}
