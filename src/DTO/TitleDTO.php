<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

/**
 * A form of address such as "Dr." or "Prof.", offered when entering a person.
 *
 * One of weclapp's simple lookup tables: see {@see AbstractLookupDTO} for the fields, which are
 * the same for all of them and were read off live records because the specification does not
 * describe this entity.
 *
 * Endpoint: /api/v2/title
 *
 * @see \miralsoft\weclapp\api\Resource\TitleResource
 */
final class TitleDTO extends AbstractLookupDTO
{
}
