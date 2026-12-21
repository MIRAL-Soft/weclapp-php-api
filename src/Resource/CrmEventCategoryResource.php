<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\CrmEventCategoryDTO;

/**
 * Resource class for the weclapp `crmEventCategory` lookup table.
 *
 * How a CRM appointment is classified, for example "Administrative".
 *
 * Endpoint: /api/v2/crmEventCategory
 *
 * @extends AbstractLookupResource<\miralsoft\weclapp\api\DTO\CrmEventCategoryDTO>
 */
class CrmEventCategoryResource extends AbstractLookupResource
{
    protected string $endpoint = 'crmEventCategory';
    protected string $dtoClass = CrmEventCategoryDTO::class;
}
