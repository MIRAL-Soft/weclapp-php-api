<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\CalendarEventDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `calendarEvent` entity.
 *
 * One entry in a calendar, with its attendees.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/calendarEvent
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\CalendarEventDTO>
 */
class CalendarEventResource extends AbstractResource
{
    protected string $endpoint = 'calendarEvent';
    protected string $dtoClass = CalendarEventDTO::class;

    /** Sensitive records: never written to the cache. */
    protected bool $cacheable = false;

    /**
     * Every entry of one calendar.
     *
     * @return list<CalendarEventDTO>
     *
     * @throws WeclappApiException
     */
    public function findByCalendarId(string $calendarId): array
    {
        /** @var list<CalendarEventDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('calendarId', $calendarId));
    }
}
