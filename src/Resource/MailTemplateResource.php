<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\MailTemplateDTO;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for the weclapp `mailTemplate` entity.
 *
 * The reusable templates for emails and letters.
 *
 * Endpoint: /api/v2/mailTemplate
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\MailTemplateDTO>
 */
class MailTemplateResource extends AbstractResource
{
    protected string $endpoint = 'mailTemplate';
    protected string $dtoClass = MailTemplateDTO::class;

    /**
     * Every template of one kind.
     *
     * @param string $type "EMAIL" or "LETTER".
     *
     * @return list<MailTemplateDTO>
     *
     * @throws WeclappApiException
     */
    public function findByType(string $type): array
    {
        /** @var list<MailTemplateDTO> */
        return $this->listAll(QueryBuilder::new()->filterEq('type', $type));
    }
}
