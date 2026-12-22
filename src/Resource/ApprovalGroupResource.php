<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\ApprovalGroupDTO;

/**
 * Resource class for the weclapp `approvalGroup` entity.
 *
 * A named group of users who can approve.
 *
 * The reference tenant holds no record of this entity; the mapping comes from the specification alone.
 *
 * Endpoint: /api/v2/approvalGroup
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\ApprovalGroupDTO>
 */
class ApprovalGroupResource extends AbstractResource
{
    protected string $endpoint = 'approvalGroup';
    protected string $dtoClass = ApprovalGroupDTO::class;
}
