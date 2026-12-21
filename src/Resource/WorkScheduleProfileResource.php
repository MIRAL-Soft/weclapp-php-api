<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\WorkScheduleProfileDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `workScheduleProfile` entity.
 *
 * The weekly patterns of working hours. The same entity serves two quite different purposes,
 * staff hours and ticket service levels, which is what the type tells apart.
 *
 * Endpoint: /api/v2/workScheduleProfile
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\WorkScheduleProfileDTO>
 */
class WorkScheduleProfileResource extends AbstractResource
{
    protected string $endpoint = 'workScheduleProfile';
    protected string $dtoClass = WorkScheduleProfileDTO::class;

    /**
     * Every profile of one kind.
     *
     * @param string $type "USER", "TICKET_SERVICE_LEVEL_AGREEMENT" or "TICKET_ASSIGNMENT_RULE".
     *
     * @return list<WorkScheduleProfileDTO>
     *
     * @throws WeclappApiException
     */
    public function findByType(string $type): array
    {
        /** @var list<WorkScheduleProfileDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('type', $type));
    }
}
