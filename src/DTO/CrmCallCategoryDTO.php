<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

/**
 * How a logged phone call is classified, for example "Administrative".
 *
 * One of weclapp's simple lookup tables: see {@see AbstractLookupDTO} for the fields, which are
 * the same for all of them and were read off live records because the specification does not
 * describe this entity.
 *
 * Endpoint: /api/v2/crmCallCategory
 *
 * @see \miralsoft\weclapp\api\Resource\CrmCallCategoryResource
 */
final class CrmCallCategoryDTO extends AbstractLookupDTO
{
}
