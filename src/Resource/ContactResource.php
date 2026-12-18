<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use miralsoft\weclapp\api\DTO\ContactDTO;
use miralsoft\weclapp\api\Exception\NotFoundException;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;

/**
 * Resource class for weclapp Contact operations.
 *
 * Wraps the /api/v2/party endpoint (filtered to contacts: parties linked
 * to a parent party via parentPartyId). Contacts are persons associated
 * with a customer or supplier organisation.
 *
 * For delta-sync with external systems use findModifiedSince()
 * to receive only contacts changed since the last synchronisation run.
 *
 * @extends AbstractResource<\miralsoft\weclapp\api\DTO\ContactDTO>
 */
class ContactResource extends AbstractResource
{
    protected string $endpoint = 'party';
    protected string $dtoClass = ContactDTO::class;

    /**
     * Restrict all queries to persons.
     *
     * This used to filter on `parentPartyId` being set, which is what a contact is. That
     * cannot be done: weclapp returns `parentPartyId: null` on every party, linked contacts
     * included, so the filter matches nothing. Verified against a live tenant on 2026-12-18 on
     * an organisation whose own record lists the contact as a stub, while the contact itself
     * reports no parent and carries no other field naming one.
     *
     * `partyType` is the closest thing the API can filter on and it is honest about what it
     * does: every contact is a person, so no contact is lost, but a private customer is a
     * person too and is included here. To get the contacts of one organisation, and nothing
     * else, use {@see findByParentPartyId()}.
     */
    protected function applyDefaultFilters(QueryBuilder $query): QueryBuilder
    {
        return $query->filterEq('partyType', 'PERSON');
    }

    /**
     * Find contacts by e-mail address (exact match).
     *
     * @return list<ContactDTO>
     *
     * @throws WeclappApiException
     */
    public function findByEmail(string $email): array
    {
        /** @var list<ContactDTO> */
        return $this->listAll(
            QueryBuilder::new()->filterEq('email', $email)
        );
    }

    /**
     * Loads full ContactDTO objects from weclapp customer contact stubs.
     *
     * When fetching a customer from the weclapp API, the `contacts` field contains
     * only stub objects with a single `id` key: no other fields are populated.
     * This method resolves each stub to a full ContactDTO by calling find() individually.
     *
     * Note: Filtering contacts via `parentPartyId-eq` does NOT work because weclapp
     * returns contact objects with `parentPartyId: null`, even when the contact is
     * linked to a parent organisation. Loading by ID is the only reliable approach.
     *
     * A stub whose contact has been deleted is skipped. Any other API error is raised,
     * so an incomplete result is never mistaken for a complete one.
     *
     * @param list<array> $stubs  The raw stubs from CustomerDTO::$contacts.
     * @return list<ContactDTO>
     *
     * @throws WeclappApiException On any API error other than a missing contact.
     */
    public function loadFromStubs(array $stubs): array
    {
        $result = [];
        foreach ($stubs as $stub) {
            if (!is_array($stub) || !isset($stub['id'])) {
                continue;
            }
            try {
                $result[] = $this->find($stub['id']);
            } catch (NotFoundException) {
                // The stub refers to a contact that no longer exists, which is the one case
                // worth skipping. Every other API error (authentication, 5xx, exhausted
                // rate limit) travels on, so the caller never receives a short list that
                // looks complete.
            }
        }
        return $result;
    }

    /**
     * Load every contact that belongs to the given parent organisation.
     *
     * Until 2.1.0 this filtered on `parentPartyId-eq` and always returned an empty list,
     * because weclapp does not populate `parentPartyId` on contact records. The link is only
     * visible from the other side: the organisation's own record carries its contacts as
     * stubs. This method therefore reads the parent and resolves those stubs, which is one
     * request for the parent plus one per contact. For a parent you have already loaded,
     * call {@see loadFromStubs()} with its `$contacts` directly and save the first request.
     *
     * This is a workaround for a defect in the weclapp API, kept deliberately: the filter
     * cannot be made to work from here. If weclapp ever populates the field, the body of this
     * method becomes a one-line filter again and nothing else changes.
     *
     * @param string $parentPartyId The weclapp ID of the parent organisation.
     * @return list<ContactDTO>
     *
     * @throws NotFoundException   If no party with that ID exists.
     * @throws WeclappApiException On any other API error.
     */
    public function findByParentPartyId(string $parentPartyId): array
    {
        $parent = $this->findRaw($parentPartyId);
        $stubs  = $parent['contacts'] ?? null;

        return is_array($stubs) ? $this->loadFromStubs($stubs) : [];
    }

    /**
     * Find all contacts that belong to a specific customer.
     *
     * @deprecated This method is misleading and will be removed in a future release.
     *
     *   The filter field `customerId` on the weclapp `/api/v2/party` endpoint is
     *   **not** the party UUID of the customer: it is an internal customer-assignment
     *   field that is rarely populated on contact records. Passing `CustomerDTO::$id`
     *   (the party UUID) here will silently return an empty list in most tenants.
     *
     *   **Use {@see loadFromStubs()} instead:**
     *   ```php
     *   // Before (broken for most callers):
     *   $contacts = $client->contacts()->findByCustomer($customer->id);
     *
     *   // After (correct):
     *   $contacts = $client->contacts()->loadFromStubs($customer->contacts);
     *   ```
     *   `CustomerDTO::$contacts` contains the raw stubs `[["id" => "..."], ...]`
     *   that weclapp embeds in the customer response. `loadFromStubs()` resolves
     *   each stub to a full `ContactDTO` via individual `find()` calls.
     *
     * @param string $customerId Internal customer-assignment ID (NOT the party UUID).
     * @return list<ContactDTO>
     *
     * @throws WeclappApiException
     */
    public function findByCustomer(string $customerId): array
    {
        /** @var list<ContactDTO> */
        return $this->listAll(
            QueryBuilder::new()->filterEq('customerId', $customerId)
        );
    }

    /**
     * {@inheritdoc}
     *
     * @return ContactDTO
     */
    public function find(string $id): ContactDTO
    {
        /** @var ContactDTO */
        return parent::find($id);
    }

    /**
     * {@inheritdoc}
     *
     * @return ContactDTO
     */
    public function create(array $data): ContactDTO
    {
        /** @var ContactDTO */
        return parent::create($data);
    }

    /**
     * {@inheritdoc}
     *
     * @return ContactDTO
     */
    public function update(string $id, array $data): ContactDTO
    {
        /** @var ContactDTO */
        return parent::update($id, $data);
    }

    /**
     * {@inheritdoc}
     *
     * @return list<ContactDTO>
     */
    public function findModifiedSince(\DateTimeInterface|int $since, ?QueryBuilder $extra = null): array
    {
        /** @var list<ContactDTO> */
        return parent::findModifiedSince($since, $extra);
    }
}
