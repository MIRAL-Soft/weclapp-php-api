<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\CalendarDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `calendar` entity.
 *
 * A calendar and who it is shared with.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/calendar
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\CalendarDTO>
 */
class CalendarResource extends AbstractResource
{
    protected string $endpoint = 'calendar';
    protected string $dtoClass = CalendarDTO::class;

    /**
     * Every calendar one user owns.
     *
     * @return list<CalendarDTO>
     *
     * @throws WeclappApiException
     */
    public function findByOwnerId(string $userId): array
    {
        /** @var list<CalendarDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('ownerId', $userId));
    }
}
