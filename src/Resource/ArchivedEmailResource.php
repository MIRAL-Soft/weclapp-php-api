<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\ArchivedEmailDTO;

/**
 * Resource class for the weclapp `archivedEmail` entity.
 *
 * An email weclapp has archived against a record.
 *
 * Records can only be listed for the entity they belong to: without entityName and entityId the API
 * answers HTTP 400, to list() and count() as well. Use findByEntity().
 *
 * The specification lists no create, update or delete operation for it. The inherited
 * methods still exist and pass on whatever the API answers.
 *
 * Endpoint: /api/v2/archivedEmail
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\ArchivedEmailDTO>
 */
class ArchivedEmailResource extends AbstractResource
{
    /** @use FindsByEntity<\miralsoft\weclapp\api\DTO\ArchivedEmailDTO> */
    use FindsByEntity;

    protected string $endpoint = 'archivedEmail';
    protected string $dtoClass = ArchivedEmailDTO::class;
}
