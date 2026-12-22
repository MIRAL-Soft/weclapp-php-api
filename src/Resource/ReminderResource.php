<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\ReminderDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `reminder` entity.
 *
 * The notes weclapp brings back to a user at a chosen time. The record a reminder is about
 * cannot be filtered on: the API rejects a filter on entityName with HTTP 400, so a caller
 * after the reminders of one record reads the user's and sifts them.
 *
 * One caution from the reference tenant. weclapp cannot serve one of its three reminder records
 * in full: reading it by ID answers HTTP 500, and so does every list page that contains it. The
 * other two read back normally. The fault is on weclapp's side. This class raises a
 * ServerException rather than quietly returning a short answer. It does so only after the usual
 * retries, which take about seven seconds with the default settings.
 *
 * Endpoint: /api/v2/reminder
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\ReminderDTO>
 */
class ReminderResource extends AbstractResource
{
    protected string $endpoint = 'reminder';
    protected string $dtoClass = ReminderDTO::class;

    /**
     * Every reminder belonging to one user, soonest due first.
     *
     * @return list<ReminderDTO>
     *
     * @throws WeclappApiException
     */
    public function findByUserId(string $userId): array
    {
        /** @var list<ReminderDTO> */
        return $this->listAll(
            QueryBuilder::new()->filterEq('userId', $userId)->sort('reminderDate')
        );
    }
}
