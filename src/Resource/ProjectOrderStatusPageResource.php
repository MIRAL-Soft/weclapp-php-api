<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\ProjectOrderStatusPageDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `projectOrderStatusPage` entity.
 *
 * What the status page of a project order shows.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/projectOrderStatusPage
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\ProjectOrderStatusPageDTO>
 */
class ProjectOrderStatusPageResource extends AbstractResource
{
    protected string $endpoint = 'projectOrderStatusPage';
    protected string $dtoClass = ProjectOrderStatusPageDTO::class;

    /**
     * Every status page of one project order.
     *
     * @return list<ProjectOrderStatusPageDTO>
     *
     * @throws WeclappApiException
     */
    public function findByProjectOrderId(string $salesOrderId): array
    {
        /** @var list<ProjectOrderStatusPageDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('projectOrderId', $salesOrderId));
    }
}
