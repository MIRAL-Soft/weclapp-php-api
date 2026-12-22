<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\TaskListDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `taskList` entity.
 *
 * A named list of tasks.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/taskList
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\TaskListDTO>
 */
class TaskListResource extends AbstractResource
{
    protected string $endpoint = 'taskList';
    protected string $dtoClass = TaskListDTO::class;

    /**
     * Every task list one user is responsible for.
     *
     * @return list<TaskListDTO>
     *
     * @throws WeclappApiException
     */
    public function findByResponsibleUserId(string $userId): array
    {
        /** @var list<TaskListDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('responsibleUserId', $userId));
    }
}
