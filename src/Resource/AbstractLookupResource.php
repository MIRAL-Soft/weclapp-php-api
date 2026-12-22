<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\AbstractLookupDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Shared behaviour for weclapp's simple lookup tables.
 *
 * These tables are short, they change rarely, and they are almost always read for one of two
 * reasons: to turn an ID that another record carries into something readable, or to offer the
 * user a choice. The two methods here serve exactly those two cases. Everything else, including
 * the inherited create, update and delete, comes from {@see AbstractResource} unchanged.
 *
 * @template T of AbstractLookupDTO
 * @extends AbstractResource<T>
 */
abstract class AbstractLookupResource extends AbstractResource
{
    /**
     * All entries that can still be chosen, in the order weclapp sorts them.
     *
     * Deactivated entries are left out. They still resolve through {@see find()}, because records
     * that referenced an entry before it was retired keep pointing at it.
     *
     * @return list<T>
     *
     * @throws WeclappApiException
     */
    public function findActive(): array
    {
        /** @var list<T> */
        return $this->listAll(
            QueryBuilder::new()->filterEq('active', 'true')->sort('positionNumber')
        );
    }

    /**
     * The whole table as an id to name map, for resolving the raw IDs other records carry.
     *
     * Reads every entry, including the deactivated ones, because an older record may well
     * reference one of those and a map that silently omitted it would resolve to nothing.
     *
     * PHP turns numeric string keys into integers, so the IDs come back as int when the map is
     * iterated. Looking up by the string ID works as usual; cast to string before passing a key on.
     *
     * @return array<int|string, string>
     *
     * @throws WeclappApiException
     *
     * @example
     * $forms = $client->legalForms()->asMap();
     * echo $forms[$customer->legalFormId] ?? '';
     */
    public function asMap(): array
    {
        $map = [];
        foreach ($this->listAll() as $entry) {
            /** @var AbstractLookupDTO $entry */
            $map[$entry->id] = $entry->name;
        }

        return $map;
    }
}
