<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\WorkingTimeRuleDTO;

/**
 * Resource class for the weclapp `workingTimeRule` entity.
 *
 * A rule limiting working time, with the breaks it requires.
 *
 * The reference tenant holds no record of this entity; the mapping comes from the specification alone.
 *
 * The specification lists no create, update or delete operation for it. The inherited
 * methods still exist and pass on whatever the API answers.
 *
 * Endpoint: /api/v2/workingTimeRule
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\WorkingTimeRuleDTO>
 */
class WorkingTimeRuleResource extends AbstractResource
{
    protected string $endpoint = 'workingTimeRule';
    protected string $dtoClass = WorkingTimeRuleDTO::class;
}
