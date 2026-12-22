<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\EmployeeDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `employee` entity.
 *
 * The personnel records behind the user accounts. These carry personal data; see
 * {@see \miralsoft\weclapp\api\DTO\EmployeeDTO} for what that means in practice.
 *
 * The specification lists no create, update or delete operation for it. The inherited
 * methods still exist and pass on whatever the API answers.
 *
 * Endpoint: /api/v2/employee
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\EmployeeDTO>
 */
class EmployeeResource extends AbstractResource
{
    protected string $endpoint = 'employee';
    protected string $dtoClass = EmployeeDTO::class;

    /** Sensitive records: never written to the cache. */
    protected bool $cacheable = false;

    /**
     * The employee behind one user account, or null when that user has no personnel record.
     *
     * @throws WeclappApiException
     */
    public function findByUserId(string $userId): ?EmployeeDTO
    {
        $result = $this->list(QueryBuilder::new()->filterEq('userId', $userId)->pageSize(1));

        /** @var EmployeeDTO|null */
        return $result->items[0] ?? null;
    }

    /**
     * The employee of one personnel number, or null when there is none.
     *
     * @throws WeclappApiException
     */
    public function findByEmployeeNumber(string $employeeNumber): ?EmployeeDTO
    {
        $result = $this->list(
            QueryBuilder::new()->filterEq('employeeNumber', $employeeNumber)->pageSize(1)
        );

        /** @var EmployeeDTO|null */
        return $result->items[0] ?? null;
    }
}
