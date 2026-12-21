<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\DTO;

/**
 * The legal form of an organisation, such as "GmbH" or "AG".
 *
 * One of weclapp's simple lookup tables: see {@see AbstractLookupDTO} for the fields, which are
 * the same for all of them and were read off live records because the specification does not
 * describe this entity.
 *
 * Endpoint: /api/v2/legalForm
 *
 * @see \miralsoft\weclapp\api\Resource\LegalFormResource
 */
final class LegalFormDTO extends AbstractLookupDTO
{
}
