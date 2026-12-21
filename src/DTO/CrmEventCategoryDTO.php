<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

/**
 * How a CRM appointment is classified, for example "Administrative".
 *
 * One of weclapp's simple lookup tables: see {@see AbstractLookupDTO} for the fields, which are
 * the same for all of them and were read off live records because the specification does not
 * describe this entity.
 *
 * Endpoint: /api/v2/crmEventCategory
 *
 * @see \miralsoft\weclapp\api\Resource\CrmEventCategoryResource
 */
final class CrmEventCategoryDTO extends AbstractLookupDTO
{
}
