<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\TranslationDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `translation` entity.
 *
 * The tenant's own translatable phrases and their wording per locale.
 *
 * Endpoint: /api/v2/translation
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\TranslationDTO>
 */
class TranslationResource extends AbstractResource
{
    protected string $endpoint = 'translation';
    protected string $dtoClass = TranslationDTO::class;

    /**
     * The translation stored under one key, or null when there is none.
     *
     * @throws WeclappApiException
     */
    public function findByKey(string $key): ?TranslationDTO
    {
        $result = $this->list(QueryBuilder::new()->filterEq('key', $key)->pageSize(1));

        /** @var TranslationDTO|null */
        return $result->items[0] ?? null;
    }
}
