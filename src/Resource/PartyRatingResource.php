<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\PartyRatingDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `partyRating` lookup table.
 *
 * A grade a customer or supplier can be given, such as an ABC classification.
 *
 * Endpoint: /api/v2/partyRating
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\PartyRatingDTO>
 */
class PartyRatingResource extends AbstractResource
{
    protected string $endpoint = 'partyRating';
    protected string $dtoClass = PartyRatingDTO::class;

    /**
     * All grades that can still be chosen, in the order weclapp sorts them.
     *
     * @return list<PartyRatingDTO>
     *
     * @throws WeclappApiException
     */
    public function findActive(): array
    {
        /** @var list<PartyRatingDTO> */
        return $this->listAll(
            QueryBuilder::new()->filterEq('active', 'true')->sort('positionNumber')
        );
    }

    /**
     * The whole table as an id to name map, for resolving the raw IDs customers and suppliers carry.
     *
     * Deactivated grades are included: a record graded before a grade was retired still
     * points at it, and a map that left it out would resolve to nothing.
     *
     * PHP turns numeric string keys into integers, so the IDs come back as int when the map is
     * iterated. Looking up by the string ID works as usual; cast to string before passing a key on.
     *
     * @return array<int|string, string>
     *
     * @throws WeclappApiException
     */
    public function asMap(): array
    {
        $map = [];
        foreach ($this->listAll() as $entry) {
            /** @var PartyRatingDTO $entry */
            $map[$entry->id] = $entry->name;
        }

        return $map;
    }
}
