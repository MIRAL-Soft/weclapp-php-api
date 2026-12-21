<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\LegalFormDTO;

/**
 * Resource class for the weclapp `legalForm` lookup table.
 *
 * The legal form of an organisation, such as "GmbH" or "AG".
 *
 * Endpoint: /api/v2/legalForm
 *
 * @extends AbstractLookupResource<\miralsoft\weclapp\api\DTO\LegalFormDTO>
 */
class LegalFormResource extends AbstractLookupResource
{
    protected string $endpoint = 'legalForm';
    protected string $dtoClass = LegalFormDTO::class;
}
