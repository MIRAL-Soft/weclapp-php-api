<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\UserRoleDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `userRole` entity.
 *
 * The named sets of permissions that can be granted to users.
 *
 * Endpoint: /api/v2/userRole
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\UserRoleDTO>
 */
class UserRoleResource extends AbstractResource
{
    protected string $endpoint = 'userRole';
    protected string $dtoClass = UserRoleDTO::class;

    /**
     * The role of one name, or null when there is none.
     *
     * @throws WeclappApiException
     */
    public function findByName(string $name): ?UserRoleDTO
    {
        $result = $this->list(QueryBuilder::new()->filterEq('name', $name)->pageSize(1));

        /** @var UserRoleDTO|null */
        return $result->items[0] ?? null;
    }
}
