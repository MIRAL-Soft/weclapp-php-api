<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Tests\Integration\Resource;

use miralsoft\weclapp\api\DTO\ContactDTO;
use miralsoft\weclapp\api\Query\QueryBuilder;
use miralsoft\weclapp\api\Tests\Integration\IntegrationTestCase;

/**
 * Live integration tests for ContactResource (/api/v2/party filtered by parentPartyId).
 * All tests are read-only.
 */
class ContactResourceIntegrationTest extends IntegrationTestCase
{
    public function test_list_returns_contact_dtos(): void
    {
        $result = $this->client()->contacts()->list(
            QueryBuilder::new()->pageSize(5),
        );

        self::assertIsArray($result->items);
        self::assertContainsOnlyInstancesOf(ContactDTO::class, $result->items);
    }

    public function test_first_contact_has_required_fields(): void
    {
        $result = $this->client()->contacts()->list(
            QueryBuilder::new()->pageSize(1),
        );

        if (empty($result->items)) {
            $this->markTestSkipped('No contacts found in this tenant.');
        }

        $contact = $result->items[0];

        self::assertNotEmpty($contact->id);
        self::assertIsInt($contact->createdDate);
        self::assertSame('PERSON', $contact->partyType, 'the resource filters to persons');

        // weclapp does not populate parentPartyId on contact records, which is why the resource
        // cannot filter on it and why findByParentPartyId() goes through the parent's stubs.
        // Asserting the defect rather than skipping around it: if this ever fails, weclapp has
        // fixed the field and the workaround in ContactResource can go.
        self::assertNull(
            $contact->parentPartyId,
            'weclapp now returns parentPartyId: see ContactResource::findByParentPartyId()',
        );
    }

    public function test_find_by_id_returns_same_record(): void
    {
        $result = $this->client()->contacts()->list(
            QueryBuilder::new()->pageSize(1),
        );

        if (empty($result->items)) {
            $this->markTestSkipped('No contacts found in this tenant.');
        }

        $id      = $result->items[0]->id;
        $contact = $this->client()->contacts()->find($id);

        self::assertInstanceOf(ContactDTO::class, $contact);
        self::assertSame($id, $contact->id);
    }

    public function test_count_returns_non_negative_integer(): void
    {
        $count = $this->client()->contacts()->count();

        self::assertIsInt($count);
        self::assertGreaterThanOrEqual(0, $count);
    }

    public function test_load_from_stubs_returns_contact_dtos(): void
    {
        // Prefer the configured test customer: its contacts array is a reliable source
        // of stubs (array of ["id" => "..."] objects embedded in the customer response).
        $customer = $this->testCustomer();

        if ($customer === null) {
            // Fallback: find the first customer that has at least one contact stub.
            $page = $this->client()->customers()->list(QueryBuilder::new()->pageSize(10));

            foreach ($page->items as $candidate) {
                if (!empty($candidate->contacts)) {
                    $customer = $candidate;
                    break;
                }
            }
        }

        if ($customer === null || empty($customer->contacts)) {
            $this->markTestSkipped('No customer with contact stubs found in this tenant.');
        }

        $contacts = $this->client()->contacts()->loadFromStubs($customer->contacts);

        // loadFromStubs() silently skips stubs that no longer resolve: so an empty
        // result is technically valid if all stubs are stale. We assert the type of
        // whatever was returned.
        self::assertIsArray($contacts);
        self::assertContainsOnlyInstancesOf(
            \miralsoft\weclapp\api\DTO\ContactDTO::class,
            $contacts,
        );

        // If any contact resolved, it must have an id.
        foreach ($contacts as $contact) {
            self::assertNotEmpty($contact->id);
        }
    }
}
