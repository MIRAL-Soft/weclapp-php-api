<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\ServiceQuotaDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `serviceQuota` entity.
 *
 * A prepaid amount of service time a customer can draw on.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * The specification lists no create operation for it. The inherited
 * methods still exist and pass on whatever the API answers.
 *
 * Endpoint: /api/v2/serviceQuota
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\ServiceQuotaDTO>
 */
class ServiceQuotaResource extends AbstractResource
{
    protected string $endpoint = 'serviceQuota';
    protected string $dtoClass = ServiceQuotaDTO::class;

    /**
     * Every service quota of one customer.
     *
     * @return list<ServiceQuotaDTO>
     *
     * @throws WeclappApiException
     */
    public function findByCustomerId(string $customerId): array
    {
        /** @var list<ServiceQuotaDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('customerId', $customerId));
    }

    /**
     * The service quotas whose status is open.
     *
     * @return list<ServiceQuotaDTO>
     *
     * @throws WeclappApiException
     */
    public function findOpen(): array
    {
        /** @var list<ServiceQuotaDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('status', 'OPEN'));
    }
}
