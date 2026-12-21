<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\BusinessHolidaysDTO;

/**
 * Resource class for the weclapp `businessHolidays` entity.
 *
 * The calendars of days that are not worked. The days themselves travel inside the calendar.
 *
 * Endpoint: /api/v2/businessHolidays
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\BusinessHolidaysDTO>
 */
class BusinessHolidaysResource extends AbstractResource
{
    protected string $endpoint = 'businessHolidays';
    protected string $dtoClass = BusinessHolidaysDTO::class;
}
