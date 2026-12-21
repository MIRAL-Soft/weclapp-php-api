<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\TicketPoolingGroupDTO;

/**
 * Resource class for the weclapp `ticketPoolingGroup` entity.
 *
 * The groups of users who share the tickets of certain categories between them.
 *
 * Endpoint: /api/v2/ticketPoolingGroup
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\TicketPoolingGroupDTO>
 */
class TicketPoolingGroupResource extends AbstractResource
{
    protected string $endpoint = 'ticketPoolingGroup';
    protected string $dtoClass = TicketPoolingGroupDTO::class;
}
