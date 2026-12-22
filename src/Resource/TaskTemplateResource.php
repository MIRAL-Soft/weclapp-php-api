<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\TaskTemplateDTO;

/**
 * Resource class for the weclapp `taskTemplate` entity.
 *
 * A template tasks are created from.
 *
 * The reference tenant holds no record of this entity; the mapping comes from the specification alone.
 *
 * Endpoint: /api/v2/taskTemplate
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\TaskTemplateDTO>
 */
class TaskTemplateResource extends AbstractResource
{
    protected string $endpoint = 'taskTemplate';
    protected string $dtoClass = TaskTemplateDTO::class;
}
