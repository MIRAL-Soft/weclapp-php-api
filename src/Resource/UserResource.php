<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\UserDTO;

/**
 * Resource class for the weclapp `user` entity.
 *
 * A weclapp user account, the thing every responsibleUserId points at.
 *
 * The specification lists no delete operation for it. The inherited
 * methods still exist and pass on whatever the API answers.
 *
 * Endpoint: /api/v2/user
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\UserDTO>
 */
class UserResource extends AbstractResource
{
    protected string $endpoint = 'user';
    protected string $dtoClass = UserDTO::class;
}
