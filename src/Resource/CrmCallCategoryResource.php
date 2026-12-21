<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\CrmCallCategoryDTO;

/**
 * Resource class for the weclapp `crmCallCategory` lookup table.
 *
 * How a logged phone call is classified, for example "Administrative".
 *
 * Endpoint: /api/v2/crmCallCategory
 *
 * @extends AbstractLookupResource<\miralsoft\weclapp\api\DTO\CrmCallCategoryDTO>
 */
class CrmCallCategoryResource extends AbstractLookupResource
{
    protected string $endpoint = 'crmCallCategory';
    protected string $dtoClass = CrmCallCategoryDTO::class;
}
