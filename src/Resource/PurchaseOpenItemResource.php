<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\PurchaseOpenItemDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `purchaseOpenItem` entity.
 *
 * A payable, with what is still outstanding on it.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * The specification lists no create, update or delete operation for it. The inherited
 * methods still exist and pass on whatever the API answers.
 *
 * Endpoint: /api/v2/purchaseOpenItem
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\PurchaseOpenItemDTO>
 */
class PurchaseOpenItemResource extends AbstractResource
{
    protected string $endpoint = 'purchaseOpenItem';
    protected string $dtoClass = PurchaseOpenItemDTO::class;

    /**
     * The payables that are not settled yet.
     *
     * @return list<PurchaseOpenItemDTO>
     *
     * @throws WeclappApiException
     */
    public function findOpen(): array
    {
        /** @var list<PurchaseOpenItemDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('cleared', 'false'));
    }

    /**
     * Every open item of one purchase invoice.
     *
     * @return list<PurchaseOpenItemDTO>
     *
     * @throws WeclappApiException
     */
    public function findByPurchaseInvoiceId(string $purchaseInvoiceId): array
    {
        /** @var list<PurchaseOpenItemDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('purchaseInvoiceId', $purchaseInvoiceId));
    }
}
