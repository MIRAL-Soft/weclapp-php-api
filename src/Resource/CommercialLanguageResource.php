<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\CommercialLanguageDTO;

/**
 * Resource class for the weclapp `commercialLanguage` entity.
 *
 * A language documents can be issued in.
 *
 * Endpoint: /api/v2/commercialLanguage
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\CommercialLanguageDTO>
 */
class CommercialLanguageResource extends AbstractResource
{
    protected string $endpoint = 'commercialLanguage';
    protected string $dtoClass = CommercialLanguageDTO::class;
}
