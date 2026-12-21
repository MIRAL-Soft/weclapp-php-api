<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\TitleDTO;

/**
 * Resource class for the weclapp `title` lookup table.
 *
 * A form of address such as "Dr." or "Prof.", offered when entering a person.
 *
 * Endpoint: /api/v2/title
 *
 * @extends AbstractLookupResource<\miralsoft\weclapp\api\DTO\TitleDTO>
 */
class TitleResource extends AbstractLookupResource
{
    protected string $endpoint = 'title';
    protected string $dtoClass = TitleDTO::class;
}
