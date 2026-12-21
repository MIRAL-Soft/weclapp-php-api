<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\UserDTO;

/**
 * Resource class for the weclapp `user` entity.
 *
 * A weclapp user account, the thing every responsibleUserId points at.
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
