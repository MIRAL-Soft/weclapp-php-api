<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\ApprovalDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `approval` entity.
 *
 * One approval process on one record, with the state of each approver.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * The specification lists no create, update or delete operation for it. The inherited
 * methods still exist and pass on whatever the API answers.
 *
 * Endpoint: /api/v2/approval
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\ApprovalDTO>
 */
class ApprovalResource extends AbstractResource
{
    protected string $endpoint = 'approval';
    protected string $dtoClass = ApprovalDTO::class;

    /**
     * Every approval on one record.
     *
     * @return list<ApprovalDTO>
     *
     * @throws WeclappApiException
     */
    public function findByEntityId(string $entityId): array
    {
        /** @var list<ApprovalDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('entityId', $entityId));
    }

    /**
     * The approvals still waiting for a decision.
     *
     * @return list<ApprovalDTO>
     *
     * @throws WeclappApiException
     */
    public function findOpen(): array
    {
        /** @var list<ApprovalDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('currentStatusType', 'OPEN'));
    }
}
