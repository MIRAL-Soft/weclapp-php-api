<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\AttendanceDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `attendance` entity.
 *
 * One stretch of attendance of an employee, with its breaks.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/attendance
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\AttendanceDTO>
 */
class AttendanceResource extends AbstractResource
{
    protected string $endpoint = 'attendance';
    protected string $dtoClass = AttendanceDTO::class;

    /** Sensitive records: never written to the cache. */
    protected bool $cacheable = false;

    /**
     * Every attendance of one employee.
     *
     * @return list<AttendanceDTO>
     *
     * @throws WeclappApiException
     */
    public function findByEmployeeId(string $employeeId): array
    {
        /** @var list<AttendanceDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('employeeId', $employeeId));
    }
}
