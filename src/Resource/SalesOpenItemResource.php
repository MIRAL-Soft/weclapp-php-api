<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\SalesOpenItemDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `salesOpenItem` entity.
 *
 * The receivables side of the ledger: one item per invoice, carrying what is still
 * outstanding and the payments applied so far.
 *
 * The specification lists no create, update or delete operation for it. The inherited
 * methods still exist and pass on whatever the API answers.
 *
 * Endpoint: /api/v2/salesOpenItem
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\SalesOpenItemDTO>
 */
class SalesOpenItemResource extends AbstractResource
{
    protected string $endpoint = 'salesOpenItem';
    protected string $dtoClass = SalesOpenItemDTO::class;

    /**
     * The items that are not settled yet, oldest first.
     *
     * This is the list a dunning run works from. The table grows with every invoice ever
     * written, while the unsettled part of it stays small, so filter rather than read it whole.
     *
     * @return list<SalesOpenItemDTO>
     *
     * @throws WeclappApiException
     */
    public function findOpen(): array
    {
        /** @var list<SalesOpenItemDTO> */
        return $this->listAll(
            QueryBuilder::new()->filterEq('cleared', 'false')->sort('createdDate')
        );
    }

    /**
     * The items belonging to one sales invoice.
     *
     * An invoice normally has one, but a partially credited or reversed invoice can have more.
     *
     * @return list<SalesOpenItemDTO>
     *
     * @throws WeclappApiException
     */
    public function findBySalesInvoiceId(string $salesInvoiceId): array
    {
        /** @var list<SalesOpenItemDTO> */
        return $this->listAll(
            QueryBuilder::new()->filterEq('salesInvoiceId', $salesInvoiceId)
        );
    }
}
