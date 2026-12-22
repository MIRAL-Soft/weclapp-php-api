<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\NotificationDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `notification` entity.
 *
 * The messages weclapp has raised for the user whose token the client is using.
 *
 * The specification lists no create, update or delete operation for it. The inherited
 * methods still exist and pass on whatever the API answers.
 *
 * Endpoint: /api/v2/notification
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\NotificationDTO>
 */
class NotificationResource extends AbstractResource
{
    protected string $endpoint = 'notification';
    protected string $dtoClass = NotificationDTO::class;

    /**
     * The messages the user has not read yet, newest first.
     *
     * @return list<NotificationDTO>
     *
     * @throws WeclappApiException
     */
    public function findUnread(): array
    {
        /** @var list<NotificationDTO> */
        return $this->listAll(
            QueryBuilder::new()->filterEq('read', 'false')->sort('createdDate', 'desc')
        );
    }
}
