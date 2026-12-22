<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\CommentDTO;

/**
 * Resource class for the weclapp `comment` entity.
 *
 * A comment on a record.
 *
 * Records can only be listed for the entity they belong to: without entityName and entityId the API
 * answers HTTP 400, to list() and count() as well. Use findByEntity().
 *
 * No comment was found on the records sampled in the reference tenant; the mapping comes from the
 * specification alone.
 *
 * Endpoint: /api/v2/comment
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\CommentDTO>
 */
class CommentResource extends AbstractResource
{
    /** @use FindsByEntity<\miralsoft\weclapp\api\DTO\CommentDTO> */
    use FindsByEntity;

    protected string $endpoint = 'comment';
    protected string $dtoClass = CommentDTO::class;
}
