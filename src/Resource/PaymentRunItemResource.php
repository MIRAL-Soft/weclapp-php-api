<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\PaymentRunItemDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `paymentRunItem` entity.
 *
 * One payment within a payment run.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * The specification lists no create, update or delete operation for it. The inherited
 * methods still exist and pass on whatever the API answers.
 *
 * Endpoint: /api/v2/paymentRunItem
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\PaymentRunItemDTO>
 */
class PaymentRunItemResource extends AbstractResource
{
    protected string $endpoint = 'paymentRunItem';
    protected string $dtoClass = PaymentRunItemDTO::class;

    /**
     * Every payment of one run.
     *
     * @return list<PaymentRunItemDTO>
     *
     * @throws WeclappApiException
     */
    public function findByPaymentRunId(string $paymentRunId): array
    {
        /** @var list<PaymentRunItemDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('paymentRunId', $paymentRunId));
    }
}
