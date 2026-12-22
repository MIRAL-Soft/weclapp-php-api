<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\PurchaseInvoiceDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `purchaseInvoice` entity.
 *
 * An invoice received from a supplier, with its items.
 *
 * The reference tenant holds no record of this entity. The filters below were checked against the
 * live API, which rejects a field name it does not know even on an empty table; what a record looks
 * like comes from the specification alone.
 *
 * Endpoint: /api/v2/purchaseInvoice
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\PurchaseInvoiceDTO>
 */
class PurchaseInvoiceResource extends AbstractResource
{
    protected string $endpoint = 'purchaseInvoice';
    protected string $dtoClass = PurchaseInvoiceDTO::class;

    /**
     * Every invoice from one supplier.
     *
     * @return list<PurchaseInvoiceDTO>
     *
     * @throws WeclappApiException
     */
    public function findBySupplierId(string $supplierId): array
    {
        /** @var list<PurchaseInvoiceDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('supplierId', $supplierId));
    }

    /**
     * Every invoice carrying one invoiceNumber. A list, because nothing says the number is unique.
     *
     * @return list<PurchaseInvoiceDTO>
     *
     * @throws WeclappApiException
     */
    public function findByInvoiceNumber(string $invoiceNumber): array
    {
        /** @var list<PurchaseInvoiceDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('invoiceNumber', $invoiceNumber));
    }

    /**
     * The invoice with one internal number, or null when there is none.
     *
     * @throws WeclappApiException
     */
    public function findByInternalInvoiceNumber(string $number): ?PurchaseInvoiceDTO
    {
        $result = $this->list(QueryBuilder::new()->filterEq('internalInvoiceNumber', $number)->pageSize(1));

        /** @var PurchaseInvoiceDTO|null */
        return $result->items[0] ?? null;
    }
}
