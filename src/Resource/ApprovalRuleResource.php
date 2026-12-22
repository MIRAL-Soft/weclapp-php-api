<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\ApprovalRuleDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `approvalRule` entity.
 *
 * A rule saying which event needs whose approval.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/approvalRule
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\ApprovalRuleDTO>
 */
class ApprovalRuleResource extends AbstractResource
{
    protected string $endpoint = 'approvalRule';
    protected string $dtoClass = ApprovalRuleDTO::class;

    /**
     * The rules that are marked active.
     *
     * @return list<ApprovalRuleDTO>
     *
     * @throws WeclappApiException
     */
    public function findActive(): array
    {
        /** @var list<ApprovalRuleDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('active', 'true'));
    }
}
