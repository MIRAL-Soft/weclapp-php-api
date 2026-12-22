<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\RecordEmailingRuleDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `recordEmailingRule` entity.
 *
 * A rule saying which event sends which email.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/recordEmailingRule
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\RecordEmailingRuleDTO>
 */
class RecordEmailingRuleResource extends AbstractResource
{
    protected string $endpoint = 'recordEmailingRule';
    protected string $dtoClass = RecordEmailingRuleDTO::class;

    /**
     * The rules that are marked active.
     *
     * @return list<RecordEmailingRuleDTO>
     *
     * @throws WeclappApiException
     */
    public function findActive(): array
    {
        /** @var list<RecordEmailingRuleDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('active', 'true'));
    }
}
