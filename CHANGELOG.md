# Changelog

All notable changes to this library are documented here.
The format follows [Keep a Changelog](https://keepachangelog.com/en/1.1.0/).

---

## [Unreleased]

Work towards covering the rest of the API. The specification this tenant is served names 109
entities, and 2.1.0 reached 13 of them. This release takes it to 96. For 38 of those no
record was found there, so they follow the specification alone; the section on them says which.

(2.1.0 shipped 16 resources; three of them, `purchaseOrder`, `shipment` and `recurringInvoice`,
address endpoints this tenant has no permission for, so its specification does not list them.)

Everything added is new surface, and existing signatures only gain optional parameters. The section
on fixes below lists the changes in behaviour. Read it if you share a cache between clients, rely on a
failed `create()` being repeated, download files, or build filters from values that may be null.

### Security: clients sharing a cache could read each other's data

The cache key held the resource and the query, but neither the tenant nor the token. Two clients of
different tenants, or of different users of one tenant, that were given the same PSR-16 cache could
therefore be served each other's `listAll()` results for up to five minutes. Both are now part of
the key, hashed. Entries written by an earlier version are not read any more and expire on their
own. Clients that never shared a cache were not affected.

`employees()`, `attendances()`, `timeRecords()`, `calendarEvents()`, `bankAccounts()`,
`bankTransactions()` and `sepaDirectDebitMandates()`, all new in this release, are never cached.
`withoutCache()` does the same for any other resource, one call at a time.

### Security: where the API token could leak

- A redirect from https to http on the tenant's own host would have carried the token over an
  unencrypted connection. Redirects are now followed to https only, and the token is removed from any
  request that is not encrypted. weclapp does not redirect in normal operation.
- The token no longer appears in the stack trace of an exception raised by the `WeclappConfig`
  constructor, nor in `print_r()` or `var_dump()` of a client.

### Fixed: behaviour that changes

- **A failed download raises an exception.** `getPdf()`, `documents()->download()` and every other
  download returned the text of a 4xx or 5xx answer as if it were the file. They now raise the same
  exceptions as any other request, and are repeated after a 429 or a 5xx.
- **`filterIn()` and `FilterOperator::NOT_IN` work.** The values were sent separated by commas, which
  weclapp rejects with HTTP 400. They are now sent as a JSON array.
- **A filter with the value null raises an `InvalidArgumentException`.** The condition used to vanish,
  and the query returned every record.
- **A condition can be repeated.** Of two conditions with the same field and operator only the last was
  sent. Now all of them are, except for `filterEq()`, where the last one still wins.
- **`ensure()` and `ensureSubscription()` look past the cache.** With a cache configured, a second call
  within five minutes created the attribute definition or the webhook again.
- **A delete repeated after a server error counts as done when the record is gone.** It used to raise a
  `NotFoundException`. A repeated update that ends in a version conflict now says that the first
  attempt may have been stored, and `getPrevious()` returns the `ServerException`.
- **`WECLAPP_MAX_RETRIES=0` switches retries off.** It was read as the default of 3.
- **`ValidationException::getErrors()` always returns arrays.** If weclapp gave only an error text, the
  entry was a plain string; the text is now under `detail`. The documented keys were wrong as well:
  entries carry `location`, `title` and `detail`, not `field` and `message`.
- **`create()` is no longer repeated after a server error.** A 5xx does not say whether weclapp had
  already stored the record, so the automatic retry could store it twice. The same goes for document
  uploads and `quotations()->convertToSalesOrder()`. Reads, updates and deletes are repeated as
  before, and so is everything after a 429. The `ServerException` now reaches the caller at once.
- **`clearCache()` without an argument drops every cached result of the endpoint.** It used to drop
  only the unfiltered `listAll()`, and left the results of filtered queries and of lookup methods in
  place.
- **An HTTP 409 that is not a version conflict no longer raises `OptimisticLockException`.** weclapp
  also answers 409 when an operation is not possible, for example "time booking disabled", where
  fetching the record again does not help. It names the reason, and any reason other than
  `optimistic_lock` now raises a `WeclappApiException` that carries it. An answer that names none is
  treated as a version conflict, as before.
- **`documents()->withDryRun()` really is a dry run.** `update()` and `delete()` ignored the setting
  on this one resource and changed or deleted the document. `upload()` and `uploadVersion()`, as well as
  `quotations()->convertToSalesOrder()` and `customAttributeDefinitions()->updateOrder()`, have no dry
  run in weclapp. They were carried out all the same and now raise a `LogicException`.

`documents()->findByEntity()` now also honours the sort order of the query passed to it, which it
silently dropped before.

### Added: fields three existing DTOs left out

- `SalesInvoiceDTO::$recurringInvoiceId`, the recurring invoice an invoice was generated from.
- Thirty fields on `RecurringInvoiceDTO`, among them the currency, the terms and method of payment
  and both addresses, read off live records because the specification has no schema for the entity.
- Fourteen fields on `CustomAttributeDefinitionDTO`, taken from the specification.

All are appended with defaults, so code that builds these DTOs positionally keeps working. A test now
compares the DTO of every resource with the specification, so that a field weclapp adds is noticed.

### Added: date accessors on the new DTOs

Every date field of the DTOs added in this release has an accessor that returns a
`DateTimeImmutable`, such as `PurchaseInvoiceDTO::getDueDate()`, next to the raw epoch milliseconds.

These and all earlier accessors return UTC, in which most of weclapp's calendar dates read as the day
before. That is unchanged, and now documented: see "Dates and Time Zones" in the README.

### Added: the seven lookup tables the DTOs already pointed at

`companySize`, `customerCategory`, `leadRating`, `leadSource`, `legalForm`, `sector` and `title`.
These were chosen first because the existing DTOs already carry them as bare IDs,
`$customer->legalFormId` and the like, with no way to turn one into a name. Each is referenced by
four or more of the DTOs the library already had.

weclapp stores all seven identically: `id`, `version`, `active`, `createdDate`,
`lastModifiedDate`, `name`, `positionNumber`, and nothing else. They therefore share
`AbstractLookupDTO` and `AbstractLookupResource` rather than repeating one shape seven times. The
base constructor is final, which is what makes the shared `fromArray()` safe; a table that ever
grows a field of its own leaves the base rather than diverging quietly inside it.

Two methods beyond the usual CRUD:

- `asMap()` returns id to name for the whole table, retired entries included, because a record
  written years ago may still reference one.
- `findActive()` returns only entries that may still be chosen, in weclapp's own order, and asks
  the API to filter rather than filtering afterwards.

**The specification describes none of these seven entities.** Their field set was read off live
records in a real tenant, and every one of the seven was exercised against that tenant before
release. The `active` filter was checked to be honoured rather than ignored: `active-eq=false`
returns nothing where `active-eq=true` returns the whole table, which is how an ignored filter
would have given itself away.

### Added: the eight reference entities that carry fields of their own

`tax`, `currency`, `paymentMethod`, `termOfPayment`, `region`, `shippingCarrier`,
`commercialLanguage` and `user`. Referenced by the existing DTOs for the same reason as the seven
above, `tax` by ten of them alone, but each has real content, so each gets its own DTO instead of
the shared lookup shape.

`UserDTO::getFullName()` joins first and last name and falls back to the login name, which is the
normal case rather than an edge case: service accounts in a tenant typically have no name.

Enum-valued fields are exposed as the raw string, the way `status` already is elsewhere, with the
permitted values listed on the `@param`. Where the schema offers hundreds of them, as `taxKey`
does with 845, the description says so instead of listing them.

Every field was taken from the schema where there is one and from live records where there is
not, and all eight were read against a real tenant before release. A field the specification
describes but that no record populated is mapped all the same and says so in its description,
rather than being quietly dropped: `paymentMethod.type` and `commercialLanguage.countryCode` are
two of them, and both are exercised as null in the tests.

### Added: the finance and accounting entities

`bankAccount`, `bankTransaction`, `ledgerAccount`, `financialYear`, `salesOpenItem`,
`accountingTransaction`, `cashAccount`, `cashAccountSheet` and `cashAccountTransaction`. This is
the part of weclapp the library could not reach at all: the chart of accounts, the journal, the
receivables and the money itself.

`BankAccountDTO` already existed, because a party carries bank details, and the standalone entity
turned out to have exactly the same field set. It needed only a resource.

Four of these carry nested objects that the API has no endpoint of its own for, so they are
hydrated along with their parent rather than left as raw arrays: `FinancialYearDTO::$periods`,
`SalesOpenItemDTO::$paymentApplications`, `AccountingTransactionDTO::$transactionDetails` and
`CashAccountSheetDTO::$cashCountItems`. `CashAccountDTO::$cashAccountSheets`, which the API sends
as bare `[{id}]` references, stays a raw list, as the other id-reference fields in the library do.

Ten lookups beyond the usual CRUD, each sending a filter that was checked against the live
tenant to be honoured rather than silently dropped:

- `salesOpenItems()->findOpen()` and `findBySalesInvoiceId()`
- `ledgerAccounts()->findByAccountNumber()`, the natural key of the chart of accounts
- `accountingTransactions()->findByTransactionNumber()`
- `bankAccounts()->findPrimary()` and `bankTransactions()->findByBankAccountId()`
- `financialYears()->findCurrent()`
- `cashAccountSheets()->findByCashAccountId()` and `findOpen()`,
  `cashAccountTransactions()->findByCashAccountSheetId()`

Amounts stay decimal strings, exactly as weclapp sends them, rather than being cast to float.

All nine were read against a real tenant. `purchaseInvoice`, `purchaseOpenItem`, `paymentRun`,
`paymentRunItem`, `sepaDirectDebitMandate`, `costCenter` and `costType` are deliberately **not** in
this batch: that tenant holds no record of any of them, so they are listed further down, with the
entities mapped from the specification alone.

### Added: nineteen more entities confirmed against live records

Each of these holds at least one record in the reference tenant.

Six classification tables: `crmCallCategory`, `crmEventCategory`, `customerLeadLossReason`,
`articleRating`, `partyRating` and `salesStage`. The first three share the shape of every other
simple lookup and extend `AbstractLookupDTO`. The other three do not, and that is the rule the
shared base already documented working as intended: the two rating tables carry a description of
what the grade means, and a sales stage carries a win probability instead of an active flag and a
sort position, so each maps the entity itself. The rating resources keep `findActive()` and
`asMap()` all the same, since a caller should not have to care why a table left the base.

Thirteen entities with fields of their own: `articlePrice`, `articleSupplySource`, `translation`,
`taxDeterminationRule`, `fulfillmentProvider`, `notification`, `reminder`, `mailTemplate`,
`userRole`, `employee`, `businessHolidays`, `workScheduleProfile` and `ticketPoolingGroup`.

More nested objects the API has no endpoint for are hydrated along with their parent:
`TranslationDTO::$values`, `ArticleSupplySourceDTO::$articlePrices`,
`WorkScheduleProfileDTO::$workScheduleDays`, `BusinessHolidaysDTO::$businessTimesDayOffs`,
`ReminderDTO::$recurringEvent` and the two assignment lists on `EmployeeDTO`. The `[{id}]`
reference lists, `userRole.includedUserRoles` and `ticketPoolingGroup.ticketCategories` among
them, stay raw, as the library's other id-reference fields do.

Thirteen lookups beyond the usual CRUD, each sending a filter that was checked against the live
tenant to be honoured rather than silently dropped:

- `articlePrices()->findByArticleId()`
- `articleSupplySources()->findBySupplierId()` and `findByArticleNumber()`, which returns a list,
  because several suppliers may use the same number
- `translations()->findByKey()`
- `taxDeterminationRules()->findForSales()` and `findForPurchasing()`
- `notifications()->findUnread()` and `reminders()->findByUserId()`
- `mailTemplates()->findByType()` and `workScheduleProfiles()->findByType()`
- `userRoles()->findByName()`
- `employees()->findByUserId()` and `findByEmployeeNumber()`

All nineteen were read against a real tenant.

An `employee` record is personnel data, and the DTO says so: date and place of birth, religion,
tax and social security numbers, health insurance, private address and private contact details
are all carried through as weclapp returns them. The class documents what that means for a
caller, and no value from the real record went into a test fixture.

One caution worth writing down. In the reference tenant weclapp cannot serve one of three
`reminder` records: reading it by ID answers HTTP 500, and so does every list page that contains
it, while the other two read back normally. That is a fault on weclapp's side, and the resource
raises a `ServerException` rather than quietly returning a short list. The user filter it relies
on was proved against `/reminder/count`, which answers normally.

### Added: forty entities mapped from the specification

`absenceType`, `approval`, `approvalGroup`, `approvalRule`, `archivedEmail`, `articleItemGroup`,
`attendance`, `blanketSalesOrder`, `calendar`, `calendarEvent`, `campaign`, `campaignParticipant`,
`comment`, `costCenter`, `costType`, `crmEvent`, `externalConnection`, `manufacturer`,
`opportunity`, `paymentRun`, `paymentRunItem`, `performanceRecord`, `priceCalculationParameter`,
`projectOrderStatusPage`, `purchaseInvoice`, `purchaseOpenItem`, `rebate`, `recordEmailingRule`,
`remotePrintJob`, `salesChannel`, `salesTeam`, `sepaDirectDebitMandate`, `serviceQuota`,
`shipmentMethod`, `tag`, `task`, `taskList`, `taskTemplate`, `timeRecord` and `workingTimeRule`.

**No record of 38 of these was found in the reference tenant, so they were mapped from the
specification and not confirmed against data.** Each DTO says so. For `comment` that rests on a
sample, because weclapp does not count comments across a tenant. `archivedEmail` and
`salesChannel` are the two exceptions; both were read live. The tests build their payloads from
`openapi_v2.json` and check that every field it lists is carried, down through the nested objects.
That shows the DTOs agree with the specification, not that weclapp's records do.

Forty-six lookups beyond the usual CRUD, among them `purchaseOpenItems()->findOpen()`,
`tasks()->findByAssignee()`, `timeRecords()->findBySalesOrderId()` and
`opportunities()->findBySalesStageId()`. Every filter they send was checked against the live API,
which answers HTTP 400 for a field name it does not know, even on an empty table.

- `comments()` and `archivedEmails()` have `findByEntity()`, because the API refuses to list or count
  either without the entity they belong to.
- `salesChannels()` offers `findActive()` and `asMap()` and is not an `AbstractResource`: the API has
  no list, no count and no access by ID for it.
- `StatusChangeDTO` is shared by the four entities whose status history has exactly a status, a date
  and a user.

Not covered: thirteen entities with neither a schema nor a record to read, listed in the README, and
the operations beyond reading and writing a record.

### Changed: `ArticlePriceDTO` can now name its article

The `/articlePrice` endpoint returns the same price shape the DTO already mapped plus one field,
the article the price belongs to. `$articleId` is appended to the end of the constructor with a
default of null, so code that builds the DTO positionally keeps working. It is null for a price
read inside an article, and for a purchase price inside a supply source, which also leaves
`$salesChannel` null.

### Added: the two interchange codes a quantity unit carries

`QuantityUnitDTO` mapped seven of the nine fields the `unit` schema describes. The tenant's own
records populate `datanormUnitCode` on five of twelve units and `zugferdUnitCode` on all twelve,
so both are now mapped, appended with defaults for the same reason as above.

### Fixed: a wrapped line in a generated docblock fell outside the docblock

The DTOs added earlier in this release had long `@param` descriptions wrapped onto continuation
lines that carried no leading asterisk and sat one column off. PHP and the coding standard both
tolerated it, but it does not match the rest of the library and it reads as a stray line. Eight
files from the finance batch are corrected; no behaviour changes.

---

## [2.1.0] - 2026-12-18

The public surface only grows: every new constructor parameter was appended and has a default, so
code that builds these DTOs positionally keeps working. What several calls *return*, however,
changes, because three query filters never reached the API. Read the first section before
updating.

### Fixed: three filter operators were spelled wrong, and queries came back unfiltered

`FilterOperator::IS_NULL`, `NOT_NULL` and `NOT_IN` emitted `-is-null`, `-not-null` and `-not-in`.
The weclapp API expects `-null`, `-notnull` and `-notin`, and it **drops a filter whose operator it
does not recognise instead of rejecting the request**. A query using one of those three was
therefore sent without that condition and answered with every record, which looks like a result
and not like an error. That is why it survived from the first version until now.

Measured against a live tenant with 2653 parties, before and after:

| Call | up to 2.0.0 | correct |
|---|---|---|
| `customers()->count()` | 2653 | 2303 |
| `suppliers()->count()` | 2653 | 67 |
| `contacts()->count()` | 2653 | 2201 |

`customers()`, `suppliers()` and `contacts()` all listed and counted **every party in the tenant**,
so the three resources were interchangeable in practice. If you stored those numbers, compared
them between runs, or paged through one of those listings, the results were wrong and they change
when you update. Nothing in your own code has to change.

`ArticleCategoryResource::findRootCategories()` uses `IS_NULL` and was returning every
category rather than the roots by the same mechanism. It is not in the table because the
tenant this was measured on has no nested categories, so both spellings answer 16 there and
the difference cannot be shown. The cause is the same and the fix covers it.

All twelve operators were then checked against the live API, each with a known expected count, and
a data-provider test pins the suffix of every one of them so a wrong spelling cannot return
unnoticed. `EQ`, `NEQ`, `GT`, `GTE`, `LT`, `LTE`, `LIKE`, `ILIKE` and `IN` were already correct.

### Fixed: findByParentPartyId() works again

`ContactResource::findByParentPartyId()` was `@deprecated` and returned an empty list for everyone.
weclapp does not populate `parentPartyId` on contact records, and the contact carries no other
field naming its parent, so the documented filter cannot work. The link is only visible from the
other side: the organisation's own record lists its contacts as stubs.

The method now reads the parent and resolves those stubs, which costs one request for the parent
plus one per contact. Same signature, same return type, and it returns contacts where it used to
return nothing. If you already hold the parent, `loadFromStubs($parent->contacts)` is the cheaper
route and is unchanged. This is a deliberate workaround for a defect on weclapp's side, documented
as such on the method; if the field is ever populated, the body becomes a filter again.

`ContactResource` also stopped filtering on `parentPartyId`, which with the corrected operator
would now match nothing at all. It filters on `partyType` instead. Every contact is a person, so
none is lost, but a private customer is a person too and is included. `findByParentPartyId()` is
the way to get the contacts of one organisation and nothing else.

### Fixed: the README named three endpoints that do not exist

`/api/v2/customer`, `/api/v2/contact` and `/api/v2/supplier` were listed for the party DTOs. The
API has none of them; all four resources read `/api/v2/party` and differ only in their filter.

### Changed: `openapi_v2.json` refreshed from the live tenant

450 to 476 paths, 308 to 346 schemas. Nothing the library models lost a field. Two endpoints
disappeared, `/internalTransportReference` and `/loadingEquipmentIdentifier`; the library has no
resource for either and the id fields referencing them are still in the `article` and `itemPick`
schemas.

The schema `articlePrice` was renamed to `salesPrice`. The field is still `article.articlePrices`,
so `ArticlePriceDTO` keeps mapping it. The rename dropped `articleId`, which the DTO never carried.

### Added: fields the schema gained

Confirmed against live records, not only against the specification: a real sales order returned
`vatAmount` 146.73 and `netAmountWithoutShippingCosts` 772.27, an invoice returned `cost` 2.49,
and a quotation returned `reminderSendType` `MAIL`.

**`SalesOrderDTO`** (10): `cost`, `costCenterId`, `vatAmount`, `vatAmountInCompanyCurrency`,
`netAmountWithoutShippingCosts`, `netAmountWithoutShippingCostsInCompanyCurrency`,
`grossAmountWithoutShippingCosts`, `grossAmountWithoutShippingCostsInCompanyCurrency`,
`lastStatusChangeUserId`, `templateLabel`.

**`SalesInvoiceDTO`** (8): the same amount group plus `cost` and `lastStatusChangeUserId`.

**`QuotationDTO`** (21): the same amount group, plus the follow-up and reminder block:
`followupType`, `followupAutomaticInquire`, `followupCompleted`, `taskTemplateId`,
`internalReminder`, `dateReminder`, `reminderCalculationType`, `reminderDateCalculationQuantity`,
`reminderDateCalculationUnit`, `reminderSendType`, `ccMailReminder`, `ccUserReminder`,
`templateLabel`, `lastStatusChangeUserId`.

The four enum-typed fields are exposed as the raw string, the way `status` already is, and the
values they can take are listed on each `@param`, read from the schema: for example
`reminderSendType` is `MAIL` or `NOTIFICATION`.

**`PartyDTO`, `CustomerDTO`, `SupplierDTO`, `ContactDTO`**: `customerActive`, see *Fixed*
below. **`BankAccountDTO`**: `paymentProviderConnectionId`.
**`ItemPickDTO`**: `customAttributes`, hydrated into `CustomAttributeDTO`.
**`SalesOrderItemDTO`**: `costCenterItems`, hydrated into
`CostCenterWithDistributionPercentageDTO`.

### Fixed

**`customerActive` reaches all four party DTOs.** `PartyDTO`, `CustomerDTO`, `SupplierDTO` and
`ContactDTO` are four views of one `party` payload and had identical 137-parameter constructors.
The new field was first carried into `PartyDTO` alone, which left a customer loaded through
`CustomerResource`, the usual path, unable to see it. All four now declare 138 fields, and a unit
test compares the four constructors against each other, so the next field cannot land in one of
them only.

**`QuotationDTO::getDateReminder()` was missing.** Every other date in that class is stored as
epoch milliseconds and read through an accessor returning `?DateTimeImmutable`:
`getQuotationDate()`, `getValidFrom()`, `getValidTo()` and the rest. `dateReminder` shipped without
its counterpart.

### Changed: two error handlers stop swallowing everything

Both caught `WeclappApiException`, the base class of the whole hierarchy, where only a missing
record was meant. They now catch `NotFoundException`:

- `ContactResource::loadFromStubs()` skipped a stub whose contact no longer exists, which is
  intended, but it skipped authentication failures, 5xx responses and exhausted rate limits the
  same way, and returned a short list that looked complete.
- `SalesInvoiceResource::fetchParty()` returned `null` for a party it could not fetch, whatever the
  reason, so a listing could come back with every party silently absent.

If you relied on either never throwing, they now can. That is the point: an incomplete result that
reports success is worse than a failure.

### Security: the API token stays on the tenant host

The token is sent in weclapp's custom `AuthenticationToken` header, installed as a Guzzle default
header and therefore attached to every request the client makes. Guzzle follows redirects on its
own and removes `Authorization` and `Cookie` when a redirect changes host, but it has no reason to
know about a vendor's custom header, so the token would have followed a redirect to any host.

`TokenHostGuard` now sits below the redirect middleware and strips the header from any request not
addressed to `{tenant}.weclapp.com`. Same-host redirects stay authenticated. The weclapp API does
not redirect today, which was checked against the heaviest case: an invoice PDF download answers
200 directly with no redirect hop. A unit test pins both halves, the leak without the guard and the
stripped header with it, so the guard can be removed again if Guzzle ever handles custom headers
itself. Injecting your own `GuzzleClient` into `HttpClient` bypasses it; the README shows how to
install it there.

### Not included

New API areas this library does not cover, left for a decision rather than guessed at: the HR
module (`employee`, `attendance`, `absenceType`, `workingTimeRule`, `businessHolidays`), the
approval workflow (`approval`, `approvalGroup`, `approvalRule`), `blanketSalesOrder`,
`salesChannelAccountingData` and `fulfillmentProvider`. Two new endpoints on entities that are
covered are also not wired up yet: `/quotation/id/{id}/updateStatus` and
`/purchaseInvoice/id/{id}/updateStatus`.

---

## [2.0.0] - 2026-12-17

The weclapp API v2 client. A major version because the API v1 classes this library began as are
gone: `APICall`, `WeclappAPICall`, `Config`, `Util`, `Article`, `ArticleCategory`, `Contact`,
`Customer`, `SalesInvoice` and `SalesOrder` in the root namespace no longer exist. What replaces
them is a typed client under `miralsoft\weclapp\api\`, described in the README under "Migration
from v1".

The sections below are in the order the work happened, newest first. They were written while this
was still a branch, which is why they read as a running account rather than as one release note.
The detail is kept on purpose: it records what was checked against the live API, and how.

### Upgrading from 1.x

- Require `^2.0`. The `1.1.x` line stays where it is and keeps resolving for anybody not ready
  to move.
- A constraint naming the development branch instead of a version still resolves, because that
  branch is not deleted. It is a moving target and gets no releases, so move it to `^2.0`.
- If the new version does not show up, run `composer clear-cache`. Packagist publishes a tag
  within minutes of it being pushed, but a local Composer cache can still be serving the
  metadata it fetched before that.

### Added: Web UI deep-link builder (browser URLs for entities)

Build the canonical browser detail-page URL for a weclapp entity, e.g. to store
a clickable cross-link in an external system (mirrors Docbee's `webLink`). Pure
URL builder: no HTTP call, no auth parameters in the URL.

**URL format (verified live, 2026-06-12):**
```
https://{tenant}.weclapp.com/app/{segment}/{id}
```
Confirmed by opening the pages in a logged-in browser and matching the URL id
against the API `id`:
- `salesInvoice` → `/app/sales-invoice/{DTO id}`
- `salesOrder` → `/app/sales-order/{DTO id}`

> The weclapp **API does not expose a deep-link/url field** for salesOrder or
> salesInvoice (checked in the spec and live on full records, no url/link value
> anywhere). The only URL fields in the schema are `quotation.publicLink` (a
> public customer-facing accept link) and `shippingCarrier.trackingUrl`, neither
> of which is an internal detail-page link. The URL therefore has to be built
> client-side; this builder does it from the tenant + a verified path mapping.

**New / changed:**
- `WeclappConfig::getWebBaseUrl(): string` → `https://{tenant}.weclapp.com/`
- `src/Util/WebUrlBuilder.php`: central, explicit `entityName → /app/ segment`
  allow-list (currently `salesOrder` → `sales-order`, `salesInvoice` →
  `sales-invoice`), easily extended with segments verified the same way.
  `isSupported()` / `supportedEntities()` helpers.
- `WeclappClient::webUrl(string $entityName, string $id): string`, generic
- `SalesOrderResource::webUrl(string $id)` / `SalesInvoiceResource::webUrl(string $id)`:
  typed convenience wrappers

```php
$client->salesOrders()->webUrl($order->id);     // https://…/app/sales-order/7000006
$client->salesInvoices()->webUrl($invoice->id); // https://…/app/sales-invoice/7000005
$client->webUrl('salesOrder', $id);             // generic
```

**Error semantics:** unknown entity name or empty id → `InvalidArgumentException`
(consistent with the rest of the library; avoids producing broken links silently).
The id is the weclapp entity id (`SalesOrderDTO::id` / `SalesInvoiceDTO::id`) and
is URL-encoded. 14 new unit tests; live-verified the generated links match the
real browser URLs.

### Removed: WebhookValidator (claimed a signature weclapp never sends)

The open contradiction around webhook signing is **settled by logging a real
delivery** (2026-06-11): weclapp sends **no signature/HMAC header of any kind**
(headers: `User-Agent: weclapp/22 (weclapp webhook sender)`, `Content-Type`,
`Content-Length`, nothing else relevant). `WebhookValidator` implemented
verification of an `X-Weclapp-Signature` header that does not exist; keeping it
would have suggested a security guarantee weclapp does not provide. Class and
test removed.

**Security model (documented in WebhookResource + README):** weclapp webhooks
are unsigned, treat them strictly as *triggers*. Always re-read the entity via
the authenticated API; never act on payload content. The only spoofing hurdle
available is a random token embedded in the subscribed URL.

### Added: WebhookEventDTO (live-confirmed incoming payload format)

The same logged delivery confirmed the exact payload structure:

```json
{"entityId":"7000001","entityName":"contact","type":"UPDATE"}
```

Key finding: the action field is named **`type`** (not `eventType` as previously
assumed) and values are uppercase. New components:

- `WebhookEventDTO`: `fromJson($rawBody)` parses an incoming delivery (returns
  null for non-webhook bodies), `getAction()` / `getEntityName()` return typed
  enums while the raw strings stay accessible.
- `WebhookEventAction` enum: `CREATE` / `UPDATE` / `DELETE` (`UPDATE`
  live-confirmed; the others follow from the atCreate/atUpdate/atDelete flags).
- `WebhookResource` docblock updated: payload section now CONFIRMED, security
  section now CONFIRMED (previously "expected"/"unconfirmed").
- 7 unit tests, fixture = the exact live payload.

```php
$event = WebhookEventDTO::fromJson(file_get_contents('php://input'));
if ($event?->getEntityName() === WebhookEntityName::SalesOrder) {
    $order = $client->salesOrders()->find($event->entityId); // authoritative read
}
```

### Removed: legacy v1 classes (BREAKING)

All API-v1 classes have been **deleted**: `APICall`, `WeclappAPICall`, `Config`,
`Util`, `Article`, `ArticleCategory`, `Contact`, `Customer`, `SalesInvoice`,
`SalesOrder` (root namespace) plus the loose v1 demo scripts under `tests/`
(`articleList.php`, `customerList.php`, `configWeclapp.php`, …).

Rationale: the weclapp v1 API is being shut down in 2026 and all active
consumers use the v2 resources. Removing the dead code eliminates the
contradiction between deprecated-but-present classes and the v2-only
documentation. Migration guide: see "Migration from v1" in the README.

`phpunit.xml` (coverage excludes) and `phpstan.neon` (now analysing all of
`src/`) were simplified accordingly.

### Fixed: SalesInvoiceResource::findOpen() filtered on a non-existent field

`findOpen()` used `openAmount-gt=0`, but `openAmount` does not exist in the
weclapp schema, **every call failed with HTTP 400** since the method was
introduced. Now filters on `paymentStatus = OPEN` (live-verified: 314 open
invoices). New `PaymentStatus` enum with all 6 schema values.

### Added: OpenAPI spec refresh tool (local-only, no cloud token)

- `bin/update-openapi-spec.php` (+ `composer spec:update`) downloads the current
  tenant spec from `https://{tenant}.weclapp.com/webapp/api/v2/meta/openapi.json`
  (credentials from env or `tests/.env.test`), validates it and overwrites
  `openapi_v2.json`. The spec file is now **tracked in git**.
- **Deliberately local only.** An earlier automated GitHub workflow for this was
  removed: weclapp tokens cannot be scoped to read-only (rights are per user, and
  each extra weclapp user costs a licence), so storing a write-capable token in a
  GitHub secret is not worth the risk. The spec is refreshed on demand with
  `composer spec:update`, keeping the token on the developer machine.
- Note: the tenant meta spec only lists licence-enabled endpoints (~450 paths)
  and misses some live endpoints entirely (e.g. `/recurringInvoice`), it is a
  reference, not complete truth.

### Added: GitHub Actions CI (token-free)

`.github/workflows/ci.yml` runs the unit tests and PHPStan (level 6) on PHP 8.3
and 8.4 for every push and pull request. **No weclapp token, no secrets, no
elevated workflow permissions required**, the unit tests are fully mocked and
the CI needs only default read access (works under a restrictive org policy).
The integration tests run locally only and never in CI. Setup guide:
`docs/CI-SETUP.md`.

### Added: webhook signature verification task for consumers

`docs/webhook-signatur-pruefung-prompt.md`, a ready-to-use prompt for webhook
consumers to log real weclapp deliveries and settle the open contradiction
between `WebhookValidator` (claims an `X-Weclapp-Signature` HMAC header) and
the live-verified WebhookResource research (claims no signing exists). The
validator's fate will be decided based on the result.

### Security & code-quality hardening (full-code review)

A complete security/bug/best-practice review of the library was performed and all
findings were fixed. **362 unit tests green, PHPStan level 6 clean.**

#### Fixed: `findBy*` methods silently capped results at 50 records ⚠️

`CustomerResource::findByCompany()/findByName()/findByEmail()`,
`ContactResource::findByEmail()/findByCustomer()` and
`SupplierResource::findByCompany()` used `list()` with the default page size (50)
while being documented as "returns all matching". Result sets with more than 50
matches were **silently truncated**. All six methods now use `listAll()` and
paginate through every page. Regression test included (1001-record scenario).

#### Security: record IDs are now URL-encoded in all request paths

New central `AbstractResource::idPath($id, $suffix)` helper applies
`rawurlencode()` to every record ID placed in a URL path, covering
`find()`/`findRaw()`/`update()`/`delete()`, all PDF download endpoints
(salesOrder, salesInvoice, quotation, shipment ×3, purchaseOrder ×2),
`QuotationResource::convertToSalesOrder()` and the internal party lookup.
Previously only `DocumentResource` encoded its IDs. Without encoding, an ID
containing `/`, `?` or `%` (e.g. from a webhook payload or user input) could
redirect the request to a different endpoint path or inject query parameters.
6 new unit tests assert the encoding (path traversal, query injection, suffix
preservation).

#### Security: `WeclappConfig` validates tenant and version format

`tenant` is interpolated into the request host
(`https://{tenant}.weclapp.com/…`); it is now restricted to subdomain-safe
characters (`[a-z0-9-]`), so a value like `evil.com/` can no longer change the
host. `version` must match `v<digits>`. Defense-in-depth, both values normally
come from trusted configuration.

#### Fixed: `NumberRangeValueDTO` dropped legitimate `"0"` entries

`salesInvoiceTypes`/`creditNoteInvoiceTypes` used bare `array_filter()`, which
removes every falsy value including the string `"0"`. Now only empty strings are
dropped (explicit `!== ''` callback).

#### Fixed: stale docblocks / return types

- `NumberRangeValueDTO::formatNextNumber()` claimed to return null ("if no prefix
  configured") but never does, return type corrected to `string`.
- `SalesOrderDTO::$currencyConversionDate` docblock said `string|null`; the
  property is `int|null` (epoch ms).
- `CustomAttributeDTO::value()` return type narrowed to `string|int|bool`
  (never returns null; the nullable wrapper is `getCustomAttributeValue()`).
- `AbstractResource::patch()` now documents the **shallow merge** semantics:
  nested structures (customAttributes, orderItems, …) are replaced wholesale,
  not deep-merged, use the dedicated helpers for nested edits.
- `cursor()` documents that the pageSize-100 default only applies when no
  QueryBuilder is passed.
- Removed unreachable `return [];` statements in `HttpClient` (dead code after
  always-throwing exception handlers).

#### Changed: legacy v1 classes emit `E_USER_DEPRECATED`

The deprecated v1 classes (`APICall`, `WeclappAPICall` and its subclasses
`Article`, `Customer`, `SalesInvoice`, `SalesOrder`, …) now trigger a silenced
`E_USER_DEPRECATED` notice on use, so consumers notice the legacy path at
runtime. They remain functional and will be removed in the next major version.

#### Changed: `WebhookResource::deactivate()` timestamp

Now uses `format('Uv')` (pure integer epoch-ms) instead of
`microtime(true) * 1000` float arithmetic, consistent with
`QueryBuilder::toEpochMs()`.

#### Added: PHPStan level 6 static analysis

`phpstan/phpstan` added as dev dependency with `phpstan.neon` (level 6, all
non-legacy source paths). All 41 initial findings fixed, including full generics
plumbing: every concrete resource is annotated with
`@extends AbstractResource<XxxDTO>`, `PaginatedResultDTO` is properly generic
(`list<T> $items`), and `$dtoClass` is typed `class-string<T>`, IDEs and PHPStan
now infer precise DTO types from `list()`/`listAll()`/`find()` without manual
`@var` hints. Run with `composer analyse`.

### Added: RecurringInvoiceResource (read-only, `/api/v2/recurringInvoice`)

Wraps weclapp's **recurring invoice** (wiederkehrende Rechnung) entity, the
template weclapp uses to auto-generate sales invoices at a fixed interval. It is
the authoritative source for a managed-service contract's billing cadence
(monthly, yearly, …) and the billed positions/quantities/amounts per customer.
This interval was previously unreadable via the library (not on SalesInvoice, not
on Article; `contractBillingCycle` is empty in practice; `InvoicingType` only knows
EFFORT/FIXED_PRICE).

**New files:**
- `src/DTO/RecurringInvoiceDTO.php` + `src/DTO/RecurringInvoiceItemDTO.php`
- `src/Enum/RecurringInvoiceIntervalType.php`
- `src/Resource/RecurringInvoiceResource.php`
- `tests/Unit/Resource/RecurringInvoiceResourceTest.php` (18 tests)

**Client accessor:** `$client->recurringInvoices(): RecurringInvoiceResource`

**Read operations** (all verified live against the miralsoft tenant, 389 records):

| Method | Description |
|---|---|
| `find($id)` | Single recurring invoice (typed `RecurringInvoiceDTO`) |
| `list($query)` / `listAll($query)` | Paginated / all, with `QueryBuilder` filtering |
| `count($query)` | Total matching count |
| `findByCustomer($customerId)` | All recurring invoices of a customer |
| `findByNumber($number)` | By human-readable number (null if absent) |
| `findModifiedSince($since, $extra)` | Delta-sync |

**Structured interval (the central value-add):**

```php
$ri = $client->recurringInvoices()->find($id);
$ri->interval;               // 1
$ri->intervalType;           // "MONTHLY" (raw)
$ri->getIntervalType();      // RecurringInvoiceIntervalType::Monthly (or null if unmapped)
$ri->getCadenceLabel();      // "every 1 MONTHLY"
$ri->intervalDayOfMonth;     // 1
$ri->getNextInvoiceDate();   // ?DateTimeImmutable
$ri->desiredInvoiceStatus;   // "OPEN_ITEM_CREATED"

foreach ($ri->recurringInvoiceItems as $item) {
    $item->articleId; $item->getQuantity(); $item->getUnitPrice(); $item->getNetAmount();
}
```

`RecurringInvoiceIntervalType` covers `MONTHLY`/`YEARLY` (confirmed live, 289/100 in
the tenant) plus `DAILY`/`WEEKLY`/`QUARTERLY`/`HALF_YEARLY` defensively;
`getIntervalType()` returns null for any unmapped value while the raw string stays
available.

**Read-only by design, verified against the live API:** the endpoint returns
`Allow: GET, HEAD, OPTIONS`; POST/PUT/DELETE all yield **HTTP 405**. There is no
create/update/delete (the consumer's "create-only later" is impossible, the API
forbids writes). The inherited `create()`/`update()`/`delete()` are overridden to
throw a clear `\LogicException` rather than issue a request that always fails.

Notes:
- The endpoint is **not described in the published OpenAPI document** but is fully
  functional on live tenants.
- There is **no explicit active/paused flag** in the schema; a future
  `nextInvoiceDate` is the practical signal that generation is ongoing.
- **Webhook (Trigger → Read):** `WebhookEntityName::RecurringInvoice` already exists;
  on a webhook event, re-read via `recurringInvoices()->find($payload['entityId'])`.

### Added: SalesInvoiceResource::findBySalesOrder()

New `findBySalesOrder(string $salesOrderId): array`, returns all `SalesInvoiceDTO`
belonging to a sales order. Slots in next to `findByCustomer()` / `findByInvoiceNumber()`.

**Encapsulates a weclapp filter quirk (live-verified against the miralsoft tenant):**
the `salesOrderId` field is **not filterable**, `salesOrderId-eq=…` is rejected with
HTTP 400 ("unexpected filter property"). The filterable path is the relation
sub-property `salesOrders.id`, which the method uses to filter **server-side**.

```php
$invoices = $client->salesInvoices()->findBySalesOrder($orderId);
// e.g. refresh the performance record (Leistungsnachweis) of each invoice
```

- **Fastest possible load:** a single paginated query (pageSize 1000) → exactly
  **one HTTP request** for any order with ≤ 1000 invoices (always true in practice).
  The server-side `salesOrders.id` filter returns only the matching invoices (e.g.
  1888 total → 1), not the whole collection. No preceding `count()` call.
- **Robust:** the result is verified client-side (zero extra requests), an invoice
  belongs to the order if its `salesOrderId` matches *or* its `salesOrders[]` relation
  contains the ID. This mirrors the "server fuzzy → client exact" pattern of other
  `findBy*` methods and guards against a silently ignored/misunderstood filter.
- Returns an **empty list** when the order has no invoices: never throws on
  "nothing found". Returns immediately (no request) for an empty `$salesOrderId`.

5 new unit tests. (`SalesOrderResource::findByOrderNumber()` already existed, so the
optional symmetric helper required no change.)

### Added: Custom attribute (user-defined field) management

Full support for weclapp custom attributes (`customAttributes` / "benutzerdefinierte
Felder"), managing the **definitions** (the field schema) and reading/writing
**values** on any entity. Mirrors the Docbee library's `ensureDefinition` /
`setCustomFieldValue` / `getCustomFieldValue` ergonomics.

**All behaviours verified live against the miralsoft tenant** (definition
`docbeeTicketId`, id=7000009, STRING, scoped to salesOrder):
ensure idempotency, atomic create-with-value + read-back, update-existing + read-back.

**New files:**
- `src/Enum/CustomAttributeType.php`: value types (STRING, INTEGER, DECIMAL, BOOLEAN, DATE, LIST, …)
- `src/Enum/CustomAttributeEntityType.php`: 24 entity types that can carry custom attributes
- `src/DTO/CustomAttributeDefinitionDTO.php`: maps `customAttributeDefinition`
- `src/Resource/CustomAttributeDefinitionResource.php`: wraps `/api/v2/customAttributeDefinition`
- 3 new unit test files (24 tests)

**Client method:** `$client->customAttributeDefinitions(): CustomAttributeDefinitionResource`

#### 1. Manage definitions

```php
use miralsoft\weclapp\api\Enum\CustomAttributeEntityType;
use miralsoft\weclapp\api\Enum\CustomAttributeType;

$defs = $client->customAttributeDefinitions();

// Idempotent ensure: creates if missing, reuses if present (returns the definition incl. id)
$def = $defs->ensure(
    CustomAttributeEntityType::SalesOrder,
    'docbeeTicketId',
    'Docbee Ticket ID',
    CustomAttributeType::String,
);

// List/find for a setup-UI dropdown
$forSalesOrder = $defs->findByEntity(CustomAttributeEntityType::SalesOrder);
$single        = $defs->findByKey('docbeeTicketId', CustomAttributeEntityType::SalesOrder);
```

| Method | Description |
|---|---|
| `ensure($entity, $key, $label, $type = String)` | Idempotent create-or-find; returns definition with `id` |
| `findByEntity($entity)` | All definitions scoped to an entity (client-side filtered) |
| `findByKey($key, $entity = null)` | Single definition by `attributeKey` |
| `find($id)` / `listAll()` / `count()` | Read (typed to `CustomAttributeDefinitionDTO`) |
| `create($data)` / `update($id, $data)` | Create / update (typed) |
| `delete($id)` | Delete a definition, ⚠️ destructive (removes the field + all its values across every entity); documented with a warning |
| `readOrder($entity)` / `updateOrder($entity, $order)` | Read/set the UI display order of custom fields per entity (`CustomAttributeDefinitionOrderDTO`) |

This covers the **complete** `/customAttributeDefinition` endpoint surface
(GET, POST, GET/{id}, PUT/{id}, DELETE/{id}, /count, /readOrder, /updateOrder).
`readOrder` verified live; `delete` is exposed but flagged destructive, schema
deletion should originate from a human operator, not automated sync.

#### 2. Write values: atomic on create, or Read-Modify-Write on update

```php
use miralsoft\weclapp\api\DTO\CustomAttributeDTO;

// Atomic: set the value in the same create call
$order = $client->salesOrders()->create([
    'customerId'       => $customerId,
    'customAttributes' => [CustomAttributeDTO::string($def->id, 'TICKET-4711')],
]);

// On an existing record: setCustomAttribute() preserves all other fields
$client->salesOrders()->setCustomAttribute(
    $orderId,
    CustomAttributeDTO::string($def->id, 'TICKET-4711'),
);
```

Typed payload builders on `CustomAttributeDTO` produce the correct value field per
type, the caller never assembles the raw payload manually:
`string()`, `number()`, `boolean()`, `date()` (accepts `DateTimeInterface` or epoch ms,
ms-precise), `selection()`.

`setCustomAttribute()` lives on `AbstractResource`, so it works for **every** entity
(salesOrder, article, customer, …). It uses the same safe Read-Modify-Write strategy
as `patch()` (full raw payload, optimistic-locking-safe, dry-run compatible).

#### 3. Read values

```php
$order  = $client->salesOrders()->find($orderId);

$ticket = $order->getCustomAttribute($def->id)?->stringValue;   // typed read (recommended)
$value  = $order->getCustomAttributeValue($def->id);            // best-effort scalar
```

`getCustomAttribute()` / `getCustomAttributeValue()` are available on **any** entity
DTO that maps `customAttributes` (SalesOrderDTO, CustomerDTO, ArticleDTO, …);
they return `null` on DTOs without custom attributes.

> weclapp returns `customAttributes` in both single-record (`find`) and list
> responses by default, no field-selector needed. Values are reliably present.

#### Important API notes (discovered during live verification)

- **Entity scope uses the `entities` array** (`["salesOrder"]`), NOT a separate
  `attributeEntityType` field. Passing `attributeEntityType` on create fails
  validation (`attributeEntityType must be empty for attributeType`). `ensure()`
  handles this correctly.
- **`entities` is not server-side filterable**: `findByEntity()` / `findByKey()`
  query by `attributeKey` and filter the entity scope client-side.
- **`attributeKey` is freely choosable** (e.g. `docbeeTicketId`) and is the stable
  idempotency handle.

### Added: QuantityUnitResource (`/api/v2/unit`)

New resource for reading and managing weclapp units of measure (Mengeneinheiten).
Primary use case: populating a setup-UI dropdown with time-based units for
time-tracking sync workflows (e.g. Docbee Exporter Zeit-Sync).

**New files:**
- `src/DTO/QuantityUnitDTO.php`: 7 fields: `id`, `version`, `createdDate`,
  `lastModifiedDate`, `name`, `description`, `timeUnitAmount`
- `src/Resource/QuantityUnitResource.php`: wraps `/api/v2/unit`
- `tests/Unit/Resource/QuantityUnitResourceTest.php`: 15 tests

**Client method:** `$client->quantityUnits(): QuantityUnitResource`

**Key finding, `timeUnitAmount` is in seconds (verified against live API):**

```
Stunde (h)  → timeUnitAmount = 3600   (= 3600 s = 1 h)
Stk., Kg, Lizenz, Gerät, … → timeUnitAmount absent (null)
Jahr, Monat → timeUnitAmount absent   (despite being time-related)
```

The unit is **seconds**, not milliseconds. Use `getMilliseconds()` to obtain
the value in ms directly (e.g. for a `msPerUnit` setup field):

```php
$unit->timeUnitAmount  // 3600  (s)
$unit->getMilliseconds() // 3_600_000  (ms)
```

**`QuantityUnitDTO` helpers:**

| Method | Description |
|---|---|
| `isTimeUnit(): bool` | `true` when `timeUnitAmount !== null`, filters out Stück, Pauschal, Lizenz, Jahr, Monat, … |
| `getMilliseconds(): ?int` | `timeUnitAmount × 1000`; null for non-time units |
| `getCreatedAt(): ?DateTimeImmutable` | epoch-ms → DateTimeImmutable |
| `getLastModifiedAt(): ?DateTimeImmutable` | epoch-ms → DateTimeImmutable |

**`QuantityUnitResource` methods:**

| Method | Description |
|---|---|
| `find(string $id): QuantityUnitDTO` | Fetch a single unit by ID |
| `listAll(?QueryBuilder): list<QuantityUnitDTO>` | All units (cacheable) |
| `findByName(string $name): QuantityUnitDTO` | Exact name match; throws `NotFoundException` |
| `findTimeUnits(): list<QuantityUnitDTO>` | Only units where `isTimeUnit() === true` |
| `create(array): QuantityUnitDTO` | Create a new unit |
| `update(string, array): QuantityUnitDTO` | Update an existing unit |
| `delete(string): void` | Delete a unit |

**Usage example (Docbee Exporter setup dropdown):**

```php
$timeUnits = $client->quantityUnits()->findTimeUnits();
foreach ($timeUnits as $unit) {
    echo "{$unit->description} ({$unit->name}) = {$unit->getMilliseconds()} ms\n";
    // "Stunde (h) = 3600000 ms"
}
```

**Docbee fail-soft guard** (`method_exists` check works automatically):

```php
if (method_exists($client, 'quantityUnits')) {
    $units = $client->quantityUnits()->findTimeUnits();
}
```

### Fixed: QueryBuilder::toEpochMs() millisecond-precision loss

`modifiedSince()` and `createdSince()` accept a `DateTimeInterface` value. The
previous implementation converted it to epoch milliseconds via
`getTimestamp() * 1000`, which silently discards any sub-second component:

```php
// BEFORE (buggy), 74 ms silently lost:
$value->getTimestamp() * 1000;  // 1779799373000 instead of 1779799373074
```

The bug caused delta-sync watermarks to be rounded down to the nearest whole
second. The last record processed in the previous run had `lastModifiedDate =
1779799373074` ms; the next run fetched with `lastModifiedDate-gt=1779799373000`,
causing that record to re-appear and be double-processed.

**Fix:** Replace `getTimestamp()` with millisecond-precise arithmetic:

```php
// AFTER, no sub-second loss:
(int) $value->format('U') * 1000 + (int) $value->format('v');
//   format('U') → Unix epoch in whole seconds (exact integer string, no float)
//   format('v') → milliseconds component 000–999 (PHP 7.1+)
```

`getTimestamp() * 1000` was intentionally avoided in the fix because
`getTimestamp()` always returns whole seconds, whereas `format('U')` returns the
same integer but as a string, the explicit `(int)` cast guarantees integer
multiplication with no float-precision risk.

**Round-trip acceptance test:**

```php
$ms = 1779799373074;
$dt = DateTimeImmutable::createFromFormat('U.u', sprintf('%d.%03d', intdiv($ms, 1000), $ms % 1000));
// toEpochMs($dt) === 1779799373074  ✓  (74 ms preserved)
```

**New / updated unit tests** (`QueryBuilderTest`):
- `test_modified_since_with_datetime`: updated formula to match canonical implementation
- `test_modified_since_preserves_sub_second_precision`: exact round-trip with `$ms = 1779799373074`
- `test_created_since_with_sub_second_datetime`: verifies `createdSince()` code path
- `test_modified_since_with_epoch_ms_preserves_milliseconds`: integer pass-through

### Added: AbstractResource::findRaw(), public raw record backup

`findRaw(string $id): array` was previously `protected`. It is now `public` and
available on every resource class (typed override added on `ArticleResource`).

**Purpose:** Return the complete, unfiltered weclapp API response as a plain PHP
array, every field the API provides, including read-only system fields
(`statusHistory`, `shipped`, `currencyConversionDate`, …) that the DTO does not
map. The result can be stored as a backup before a write operation and passed
unmodified to `update()` to restore the record to exactly this state.

```php
// Step 1: take a full backup before any write
$backup = $client->articles()->findRaw($articleId);

// Step 2: perform your write (patch, addOrderItem, custom update, …)
$client->articles()->patch($articleId, ['name' => $newName]);

// Step 3, if something went wrong, restore:
//   (must merge the current version first to honour optimistic locking)
$current = $client->articles()->findRaw($articleId);
$client->articles()->update($articleId, array_merge($backup, ['version' => $current['version']]));
```

**Optimistic locking caveat:** The `version` field in the snapshot reflects the
state at backup time. If the record was modified between the backup and the
restore, weclapp rejects the PUT with HTTP 409 (`OptimisticLockException`).
Always merge the current `version` into the backup before calling `update()`.

**Note on absent fields:** weclapp omits optional fields whose value is `null`
or empty from GET responses. The raw array therefore does not always contain
every key the DTO maps (the DTO fills those absent keys with defaults). This
does not affect backup/restore correctness: a PUT without an absent field leaves
that field at its current value, which was already `null`.

**`ArticleWriteIntegrationTest`**, two additional tests:

- `test_find_raw_round_trip_preserves_all_business_fields`: load raw → `update()`
  unchanged → re-fetch and assert `articleNumber`, `name`, `active`, `articleCategoryId`
  are all identical (verifies the round-trip is truly lossless for business data)
- `test_find_raw_contains_all_api_fields`: asserts required fields are present,
  verifies no data transformation occurs in `findRaw()` (raw values match DTO values
  for every shared key), and confirms the response is substantially richer than a stub

### Added: AbstractResource::patch(), safe partial field update (Read-Modify-Write)

All resource classes now expose a `patch()` method for changing individual fields
on an existing record without affecting any other field.

**Problem solved:** weclapp's `PUT` endpoint treats absent fields as "reset to
null/default". A call to `update($id, ['name' => 'New'])` would silently erase
every other field on the record (description, category, prices, EAN, …). The
only safe alternative was to fetch the full record first, but this required
callers to implement the Read-Modify-Write pattern themselves.

**Solution:** `patch()` encapsulates the pattern:

```php
// Change only the name: all other fields are preserved automatically
$article = $client->articles()->patch($id, ['name' => 'Corrected Name']);

// Works on any resource that doesn't override it
$customer = $client->customers()->patch($id, ['company' => 'New GmbH']);
```

**Behaviour:**
1. `findRaw($id)`: fetches the complete raw record including all read-only system
   fields (`statusHistory`, `shipped`, `currencyConversionDate`, …)
2. Merges `$fields` on top; `id` and `version` from `$fields` are silently stripped
   (always taken from the live GET to prevent stale-version errors)
3. `update($id, $merged)`: PUTs the full merged payload back

**Optimistic locking:** If another process modifies the record between the GET and
the PUT, weclapp returns HTTP 409 → `OptimisticLockException`. The caller must
re-fetch and retry.

**Dry-run compatible:** The GET is always real; the PUT honours `withDryRun()`.

```php
// Validate the patch without persisting
$preview = $client->articles()->withDryRun()->patch($id, ['name' => 'Preview']);
// $preview->id === '' (not saved), name reflects submitted value
```

**Typed override on `ArticleResource`:** Returns `ArticleDTO` (not `AbstractDTO`).
Further resource-specific overrides can be added on demand.

**`ArticleWriteIntegrationTest`** (requires `WECLAPP_ALLOW_WRITES=true`) verifies:
- Round-trip: load article → patch name → assert other fields unchanged → re-fetch confirms persistence → restore original name
- Dry-run variant: PUT not persisted, name unchanged on re-fetch
- Empty `$fields` → `InvalidArgumentException`

### Fixed: SalesOrderResource Read-Modify-Write methods sent incomplete payload

`addOrderItem()`, `updateOrderItem()` and `removeOrderItem()` were broken in both
dry-run and production mode. They submitted a partial payload containing only
`version` and `orderItems`, causing weclapp to reject the PUT with:

> HTTP 400, property `statusHistory` is read-only

**Root cause:** weclapp treats absent fields in a PUT payload as "reset to null".
When a null is assigned to a read-only field such as `statusHistory`, `shipped` or
`currencyConversionDate`, weclapp raises a validation error even though the value
was not intentionally changed.

**Fix:** All three methods now call the new `AbstractResource::findRaw()` helper to
obtain the complete, unmodified API response as a plain array, mutate only the
`orderItems` key, and PUT the full record back. weclapp sees no change to the
read-only fields and the validation passes.

**New protected method:** `AbstractResource::findRaw(string $id): array`, fetches
a record as a raw associative array (bypassing DTO hydration), intended exclusively
for Read-Modify-Write operations that must round-trip all fields.

### Fixed: SalesInvoiceResource::resolveCustomerDisplayName() undefined property access

`resolveCustomerDisplayName()` referenced three properties that do not exist on
`SalesInvoiceDTO`: `$customerName`, `$partyId`, and `$customerNumber`. At runtime
these produced PHP notices ("Undefined property") and the fallback chain silently
returned `'Unknown'` for every invoice.

**Fix:** The method now uses `$invoice->customerId` (the only customer identifier
present on `SalesInvoiceDTO`) to call `fetchParty()` and delegates display-name
resolution to `PartyDTO::getDisplayName()`.

### Fixed: WebhookResource::reactivate() now live-verified

The `reactivate()` docblock previously contained:

> ⚠️ The behaviour of PUT with `deactivatedDate: null` has NOT been verified
> against the live weclapp API.

A new write integration test (`test_reactivate_webhook_clears_deactivated_date`)
performs a full deactivate → reactivate cycle and confirms the behaviour against
the live API. The warning has been removed from the method docblock.

### Added: Write integration tests + dry-run integration tests

**`DryRunIntegrationTest`** (safe against any tenant, no `WECLAPP_ALLOW_WRITES` required):
Tests the dry-run feature end-to-end against the real weclapp API:
- Customer update (round-trip validate) and field-reflection
- SalesOrder create with valid / invalid customerId
- `addOrderItem()` via Read-Modify-Write: real GET + dry-run PUT
- Quotation create + update, Article create + update
- SalesInvoice update, Supplier create + update, Contact create + update

**`WebhookWriteIntegrationTest`** (opt-in: requires `WECLAPP_ALLOW_WRITES=true`):
Write-capable integration tests. All tests clean up after themselves (try/finally)
even if assertions fail, keeping the tenant clean.

```bash
WECLAPP_ALLOW_WRITES=true php vendor/bin/phpunit --testsuite Write
```

- Full Create → Update → Delete lifecycle
- `ensureSubscription()`: idempotency, flag merging
- `deactivate()` + `reactivate()` full cycle (live-verified)
- `findByUrl()` on a freshly created webhook

**`phpunit.xml`:** Separate `Write` testsuite; credentials loaded from `tests/.env.test`.

**Test fixture anchors**, `IntegrationTestCase` resolves two optional env vars once per
PHPUnit process and caches the result, giving all integration tests stable, named test data:

```ini
# tests/.env.test
WECLAPP_TEST_CUSTOMER_NUMBER=K-10042   # resolved once via findByCustomerNumber()
WECLAPP_TEST_SALES_ORDER_NUMBER=SO-123 # resolved once via findByOrderNumber()
```

The `SalesOrderDTO.customerId` of the test order is reused for all create-dry-run tests
(SalesOrder, Quotation, Contact), eliminating "invalid customerId" failures that occurred
when fallback code picked an arbitrary first customer from a list.

**Expanded integration test coverage, 12 additional test methods across 5 files:**

| New test | File | What it verifies |
|---|---|---|
| `test_find_by_customer_number_returns_same_record` | Customer | Happy path, uses `WECLAPP_TEST_CUSTOMER_NUMBER` anchor |
| `test_find_by_customer_number_throws_not_found_for_unknown` | Customer | `NotFoundException` on bogus number |
| `test_find_by_customer_returns_sales_order_dtos` | SalesOrder | Filter by `customerId`; anchor order must appear in result |
| `test_find_by_status_returns_sales_order_dtos` | SalesOrder | All returned items have the requested status |
| `test_find_credit_notes_returns_sales_invoice_dtos` | SalesInvoice | Only `CREDIT_NOTE` type returned |
| `test_resolve_customer_display_name_returns_non_empty_string` | SalesInvoice | Party lookup + `getDisplayName()` |
| `test_load_from_stubs_returns_contact_dtos` | Contact | Resolves `CustomerDTO.$contacts` stubs to full DTOs |
| `test_cursor_yields_article_dtos` | Article | Generator paginates lazily; forced page boundary (pageSize 2) |
| `test_reactivate_webhook_clears_deactivated_date` | WebhookWrite | Full deactivate → reactivate cycle, re-fetch confirms persistence |

### Added: Dry-run mode (`AbstractResource::withDryRun()`)

All resource classes now support weclapp's built-in dry-run mechanism
(`?dryRun=true` query parameter) for validating write operations without
persisting data.

**API:**

```php
$resource = $client->salesOrders()->withDryRun(); // returns a clone, original unchanged
```

`withDryRun()` returns a lightweight clone of the resource with dry-run mode
enabled. The original instance is **never mutated**, successive calls to the
same `$client->salesOrders()` always return a fresh, non-dry-run resource.
Use `withDryRun(false)` to get a non-dry-run clone of an already-dry-run resource.

**Affected methods:** `create()`, `update()`, `delete()`.
Read operations (`find`, `list`, `listAll`, `cursor`, etc.) are unaffected.

**Response behaviour:**
- `create()` / `update()`: weclapp returns `HTTP 200` (instead of 201) with the
  full entity body minus `id`, `version`, `createdDate`, `lastModifiedDate`.
  Those four fields will be `''` / `0` in the returned DTO (the DTO default for
  absent string/int fields). All business-computed fields are populated.
- `delete()`: weclapp returns `HTTP 200` (instead of 204); the response body is
  silently ignored and `void` is returned, consistent with a normal delete.
- Errors (`400`, `404`, `409`, …) are thrown as the same typed exceptions as in
  a real call, `ValidationException`, `NotFoundException`,
  `OptimisticLockException`, etc.

**Examples:**

```php
// Validate a new sales order without saving it
$order = $client->salesOrders()->withDryRun()->create([
    'customerId' => 'cust-123',
    'orderItems' => [['articleId' => 'art-1', 'quantity' => '2.00']],
]);
// $order->id === '' (not persisted), $order->status and other fields populated

// Test whether an update would pass validation
try {
    $client->customers()->withDryRun()->update($id, ['vatId' => 'INVALID']);
    echo 'Update would succeed.';
} catch (ValidationException $e) {
    echo 'Would fail: ' . implode(', ', $e->getErrors());
}

// Verify a delete would not be rejected by business rules
try {
    $client->articles()->withDryRun()->delete($articleId);
    echo 'Safe to delete.';
} catch (WeclappApiException $e) {
    echo 'Cannot delete: ' . $e->getMessage();
}

// isDryRun() helper for conditional logic
$res = $client->salesOrders()->withDryRun();
if ($res->isDryRun()) { /* ... */ }
```

**Implementation:** `withDryRun()` is defined on `AbstractResource` and is
therefore available on every resource class (`customers()`, `salesOrders()`,
`articles()`, etc.) with no per-resource changes required. The `bool $dryRun`
flag is propagated to `HttpClient::post()`, `HttpClient::put()`, and
`HttpClient::delete()`, each of which appends `?dryRun=true` to the URL.

### Added: WebhookResource idempotent setup helpers + full entityName enum

**`WebhookEntityName` enum, expanded from 10 to 121 cases**

Verified against a live weclapp tenant's webhook configuration UI on 2026-05-04.
The 117 confirmed values are organised into categories (Party/CRM, Articles,
Sales, Purchasing, Finance, HR, Tasks, Communication, Users, Misc).
Four legacy values retained from the previous library version are annotated as
potentially module-specific (`PurchaseOrder`, `Shipment`, `Ticket`, `Contract`).
Beta-quality entity names are marked with `@beta` in their case docblock.

Key findings documented in the enum:
- `customer`, `contact` and `party` are **distinct** entityNames: all three exist.
- There is **no** `salesOrderItem` entityName: item changes fire as `salesOrder` update events.
- `webhook` itself is a valid entityName (meta-subscriptions).

**`WebhookResource`, 6 new methods**

- **`ensureSubscription(string $entityName, string $url, bool $atCreate, bool $atUpdate, bool $atDelete, string $requestMethod): WebhookDTO`**

  Idempotent upsert: creates the subscription if it does not exist, returns the
  existing one unchanged if all requested flags are already set, or merges flags
  additively and updates if a new flag is needed. Safe to call on every application
  start with no duplicate subscriptions created.

  ```php
  // Safe to call repeatedly: only writes to the API when something actually changes
  $client->webhooks()->ensureSubscription(
      entityName: WebhookEntityName::SalesOrder->value,
      url:        'https://my-app.example.com/webhooks/weclapp',
      atCreate:   true,
      atUpdate:   true,
  );
  ```

- **`findByUrl(string $url): list<WebhookDTO>`**: all subscriptions pointing to a given URL (exact match, client-side filter).
- **`findByEntityName(string $entityName): list<WebhookDTO>`**: all subscriptions for a given entity type (client-side filter).
- **`deactivate(string $id): WebhookDTO`**, soft-deactivates a webhook by setting `deactivatedDate`; idempotent.
- **`reactivate(string $id): WebhookDTO`**, clears `deactivatedDate`; idempotent. ⚠️ Not yet verified against live API, see method docblock.
- **`delete(string $id): void`**, permanent deletion (explicit typed override).

**Research documentation** added as a block comment in `WebhookResource`:
endpoint, HTTP methods, schema, entityName findings, incoming payload structure
(unconfirmed, log live traffic to verify), deactivation mechanics, no-HMAC note.

### Added: SalesOrderResource item operations (Read-Modify-Write)

Three methods for modifying order line items in place. weclapp does not expose a
dedicated item endpoint, items are embedded in the order and must be written back
via `PUT salesOrder/id/{id}`. All three methods follow the same
**Read → Mutate → Write** pattern and carry the current `version` field to satisfy
weclapp's optimistic locking requirement.

If another process modifies the order between the GET and the PUT, weclapp responds
with HTTP 409 and an `OptimisticLockException` is thrown. The caller is expected to
re-fetch the order and retry.

- **`SalesOrderResource::addOrderItem(string $orderId, array $data): SalesOrderDTO`**

  Appends a new line item to the order. Requires at least one of `articleId` or
  `title` in `$data`; all other fields (quantity, unitPrice, taxId, …) are optional.
  Throws `\InvalidArgumentException` if neither field is provided.

  ```php
  $updated = $client->salesOrders()->addOrderItem($orderId, [
      'articleId' => 'art-42',
      'quantity'  => '3.00',
  ]);
  ```

- **`SalesOrderResource::updateOrderItem(string $orderId, string $itemId, array $data): SalesOrderDTO`**

  Merges `$data` into the existing item identified by `$itemId`. Only the fields
  present in `$data` change; all other item fields retain their current values.
  Throws `NotFoundException` if no item with that ID exists in the order.

  ```php
  $updated = $client->salesOrders()->updateOrderItem($orderId, $itemId, [
      'quantity'  => '5.00',
      'unitPrice' => '8.50',
  ]);
  ```

- **`SalesOrderResource::removeOrderItem(string $orderId, string $itemId): SalesOrderDTO`**

  Removes the item identified by `$itemId` from the order.
  Throws `NotFoundException` if no item with that ID exists.

  ```php
  $updated = $client->salesOrders()->removeOrderItem($orderId, $itemId);
  ```

### Added: findByNumber() convenience lookups (SalesOrder, SalesInvoice, Quotation)

Human-readable number lookup on the three main sales document resources.
All three follow the same pattern: `list()` with an equality filter on the number field,
`pageSize(1)`, and throw `NotFoundException` if the result set is empty.

- **`SalesOrderResource::findByOrderNumber(string $orderNumber): SalesOrderDTO`**

  Finds a sales order by its UI-visible order number (e.g. `"SO-10042"`).

  ```php
  $order = $client->salesOrders()->findByOrderNumber('SO-10042');
  ```

- **`SalesInvoiceResource::findByInvoiceNumber(string $invoiceNumber): SalesInvoiceDTO`**

  Finds a sales invoice by its invoice number (e.g. `"RE-10042"`, `"CLX-1061"`, `"PR-0007"`).
  Works for all invoice types including credit notes and proforma invoices.

  ```php
  $invoice = $client->salesInvoices()->findByInvoiceNumber('RE-10042');
  ```

- **`QuotationResource::findByQuotationNumber(string $quotationNumber): QuotationDTO`**

  Finds a quotation by its quotation number (e.g. `"ANG-10042"`).

  ```php
  $quotation = $client->quotations()->findByQuotationNumber('ANG-10042');
  ```

### Added: ArticleResource::findCategoryIdByNumber()

- **`ArticleResource::findCategoryIdByNumber(string $articleNumber): ?string`**

  Convenience wrapper: looks up an article by its SKU and returns its
  `articleCategoryId`. Returns `null` when the article has no category assigned.
  Throws `NotFoundException` when no article with that number exists.

  ```php
  $categoryId = $client->articles()->findCategoryIdByNumber('ART-10042');
  // → "cat-uuid" or null
  ```

### Fixed: getDisplayName() uses partyType instead of company presence

All three party-based DTOs (`CustomerDTO`, `PartyDTO`, `SupplierDTO`) checked
`company !== null` to decide between ORGANIZATION and PERSON rendering. A PERSON
customer/supplier who has a non-null `company` field (their employer) would have had
the company name returned instead of "First Last", semantically wrong and a silent
data error in any downstream system.

**Changes:**

- **`CustomerDTO::getDisplayName()`**, condition changed from `company !== null` to
  `partyType === 'ORGANIZATION'`; fallback chain extended:
  - ORGANIZATION: `company ?? customerNumber ?? ''`
  - PERSON: `"firstName lastName"` → `company` (employer) → `customerNumber` → `''`

- **`PartyDTO::getDisplayName()`**, same fix; number fallback:
  `customerNumber ?? supplierNumber ?? ''` (PartyDTO covers both party roles)

- **`SupplierDTO::getDisplayName()`**, same fix; fallback chain:
  - ORGANIZATION: `company ?? supplierNumber ?? ''`
  - PERSON: `"firstName lastName"` → `company` → `supplierNumber` → `''`

- **`ContactDTO::getDisplayName()`**, added as a thin alias for `getFullName()`.
  Contacts are always `PERSON` type, so the result is always `"firstName lastName"`.
  Provides a consistent `getDisplayName()` surface across all four party DTOs.
  `getFullName()` is retained for backward compatibility.

### Added: ContactResource::loadFromStubs()

- **`ContactResource::loadFromStubs(list<array> $stubs): list<ContactDTO>`**,
  resolves the raw contact stubs embedded in `CustomerDTO::$contacts` to full
  `ContactDTO` objects.

  **Background:** The weclapp API embeds contacts in a customer response as stubs,
  `[{"id": "7000001"}]`, with no other fields populated. Filtering via
  `parentPartyId-eq` does not work either, because weclapp returns contact objects with
  `parentPartyId: null` even when the contact is linked to a parent organisation.
  Loading each contact individually by ID via `find()` is the only reliable approach.

  ```php
  $customer  = $client->customers()->find($id);
  $contacts  = $client->contacts()->loadFromStubs($customer->contacts);
  // → list<ContactDTO> with all fields populated
  ```

  Stubs with a missing or malformed `id` key are silently skipped.
  Stubs whose `find()` call fails (e.g. deleted contact) are also skipped, the
  remaining contacts are still returned.

### Deprecated: ContactResource::findByParentPartyId()

- **`ContactResource::findByParentPartyId(string $parentPartyId)`**, marked `@deprecated`.
  Verified non-functional: the weclapp API returns contact party objects with
  `parentPartyId: null` even for contacts that are genuinely linked to a parent
  organisation. The `parentPartyId-eq` filter therefore always returns zero results.

  **Use `loadFromStubs()` instead**, pass `CustomerDTO::$contacts` directly:
  ```php
  // Before, always returns [] in practice:
  $contacts = $client->contacts()->findByParentPartyId($customer->id);

  // After, correct:
  $contacts = $client->contacts()->loadFromStubs($customer->contacts);
  ```

### Deprecated: ContactResource::findByCustomer()

- **`ContactResource::findByCustomer(string $customerId)`**, marked `@deprecated`.
  The method filters on the party field `customerId`, which is **not** the party UUID
  of the parent organisation. Callers who pass `CustomerDTO::$id` (the party UUID)
  silently receive an empty list in most tenants.

  **Use `loadFromStubs()` instead:**
  ```php
  // Before (broken):
  $contacts = $client->contacts()->findByCustomer($customer->id);

  // After (correct):
  $contacts = $client->contacts()->loadFromStubs($customer->contacts);
  ```

  Both deprecated methods are retained for backward compatibility and will be removed
  in a future major release.

### Fixed: Enum gaps discovered by live integration tests

- **`SalesOrderStatus`**: added `CLOSED` case. Some weclapp tenants put fulfilled orders
  into a `CLOSED` state that was not previously covered by the enum. The status-enum test
  in `SalesOrderResourceIntegrationTest` now passes for those tenants.

- **`QuotationStatus`**, added short-form aliases for the five standard states:
  `ACCEPTED`, `REJECTED`, `IN_PROCESS`, `SENT`, `EXPIRED`.
  Some weclapp tenants return these values without the `QUOTATION_` prefix. The live test
  caught `ACCEPTED` and `REJECTED` in this tenant; the remaining aliases were added
  pre-emptively to prevent future failures.

### Added: Integration test suite (live API tests)

- **`tests/Integration/IntegrationTestCase`**: base class for all live API tests.
  Loads `tests/.env.test` automatically (gitignored), creates a `WeclappClient` from
  `WECLAPP_TENANT` + `WECLAPP_TOKEN` env vars, and calls `markTestSkipped()` when
  credentials are absent, no failures without credentials.

- **`tests/Integration/Resource/CustomerResourceIntegrationTest`**: verifies list,
  find-by-id, count-matches-total and `modifiedSince` filter against the live API.

- **`tests/Integration/Resource/SalesInvoiceResourceIntegrationTest`**: verifies list,
  find-by-id, `SalesInvoiceStatus` enum coverage (flags unknown statuses as test failures
  so new API values are caught early) and count-matches-total.

- **`tests/Integration/Resource/ArticleResourceIntegrationTest`**: verifies list,
  find-by-article-number, that `NotFoundException` is thrown for unknown numbers and
  count-matches-total.

- **`tests/Integration/Resource/NumberRangeResourceIntegrationTest`**: verifies that
  at least one number range exists, that all returned types are known enum values
  (emits a warning for unknown ones), that values exist for each range and that
  `isCurrentlyActive()` returns a bool without throwing.

- **`tests/.env.test.example`**: updated template, only `WECLAPP_TENANT` + `WECLAPP_TOKEN`
  are required (URI is now derived automatically; `WECLAPP_URI` removed).

- **`phpunit.xml`**, `Integration` testsuite added alongside `Unit`. Run selectively:
  `phpunit --testsuite Unit` (fast, offline) · `phpunit --testsuite Integration` (live).

### Fixed: Security: hardcoded credentials and parse_str() removed

- **`tests/configWeclapp.php`**: hardcoded production API token removed; credentials
  are now read from `WECLAPP_TENANT` / `WECLAPP_TOKEN` env vars; the v1 URI is derived
  from the tenant subdomain automatically.

- **`src/Resource/DocumentResource::findByEntity()`**, replaced `parse_str()` round-trip
  with direct query-string concatenation (`http_build_query` + `&` append). The extra
  QueryBuilder fragment is built once outside the pagination loop.

- **`.gitignore`**: `tests/.env.test`, `.env`, `.env.*.local`, `phpunit.xml.local` and
  `.phpunit.result.cache` added so local credential files can never be committed.

### Added: Number Range support (proforma invoice detection for DATEV)

- **`NumberRangeType` enum**: all 45 entity types that have a configurable number range in
  weclapp (e.g. `SALES_INVOICE`, `PROFORMA_INVOICE`, `SALES_INVOICE_CANCELLATION`).
  Key insight: proforma invoices are **NOT** identified by `salesInvoiceType`, that enum
  contains no proforma value in the weclapp API spec. Proforma invoices are distinguished
  exclusively by their `invoiceNumber` prefix (e.g. `"PR-"`) which is derived from the
  `PROFORMA_INVOICE` number range configuration, queryable at runtime.

- **`NumberRangeDTO`**: maps the `numberRange` schema (`/api/v2/numberRange`).
  Fields: identity (`id`, `version`, `createdDate`, `lastModifiedDate`) + `type`
  (a `numberRangeType` string value).
  Helper: `getType(): ?NumberRangeType`, returns the typed enum case.

- **`NumberRangeValueDTO`**: maps the `numberRangeValue` schema (`/api/v2/numberRangeValue`).
  All 12 fields beyond identity: `numberRangeId`, `interval`, `lastValue`, `length`,
  `prefix` (e.g. `"PR-"`), `suffix`, `validFromDate`, `validToDate`,
  `salesInvoiceTypes` (`list<string>`), `creditNoteInvoiceTypes` (`list<string>`),
  `salesChannels`, `articleCategories`.
  Helper methods:
  - `isCurrentlyActive(): bool`, `true` if today falls within the validity period
  - `getValidFrom(): ?DateTimeImmutable`, `getValidTo(): ?DateTimeImmutable`
  - `formatNextNumber(): string`, formats the next number (e.g. `"PR-0042"`) based
    on `lastValue + interval`, optionally zero-padded to `length` digits

- **`NumberRangeResource`**: read-only resource for `/api/v2/numberRange`.
  Methods:
  - `find(string $id): NumberRangeDTO`
  - `findByType(NumberRangeType|string $type): ?NumberRangeDTO`, returns the range
    configured for the given entity type, or `null` if not configured
  - `getProformaInvoicePrefix(): ?string`, two-step API lookup:
    1. `GET /numberRange?type-eq=PROFORMA_INVOICE`: find the proforma range
    2. `GET /numberRangeValue?numberRangeId-eq={id}`: read the configured prefix
    Returns the tenant-specific prefix (e.g. `"PR-"`) or `null` if not configured.
    When multiple values exist, the currently active one is preferred.

- **`NumberRangeValueResource`**: read-only resource for `/api/v2/numberRangeValue`.
  Methods:
  - `find(string $id): NumberRangeValueDTO`
  - `findByNumberRange(string $numberRangeId): list<NumberRangeValueDTO>`: all value
    entries for a given range (multiple can exist for different channels / periods)
  - `findPrefix(string $numberRangeId): ?string`, prefix of the currently active value

- **`WeclappClient::numberRanges()`**, factory for `NumberRangeResource`.
- **`WeclappClient::numberRangeValues()`**, factory for `NumberRangeValueResource`.

**Design rationale:** `isProformaInvoice()` was deliberately NOT added to `SalesInvoiceDTO`.
The API's `salesInvoiceType` enum contains no proforma-specific value, so any detection
based on that field would permanently return `false`. The only reliable signal is the
`invoiceNumber` prefix, which is tenant-configurable. Embedding a hardcoded prefix like
`"PR-"` in the DTO would violate the 1:1 API mirror principle and break silently whenever
a tenant customises their number range. The correct approach:
```php
// Once at startup: cache the result
$prefix = $client->numberRanges()->getProformaInvoicePrefix(); // e.g. "PR-"

// When processing invoices for DATEV
$forDatev = array_filter(
    $client->salesInvoices()->listAll(),
    fn($inv) => $prefix === null || !str_starts_with($inv->invoiceNumber, $prefix)
);
```

---

### Added: DropshippingFormTextsDTO + DTO field corrections

- **`DropshippingFormTextsDTO`**: new typed DTO for the `dropshippingDeliveryNoteFormTextBlockData`
  schema embedded in `PurchaseOrderDTO::$dropshippingDeliveryNoteFormTexts`.
  3 fields: `recordComment`, `recordFreeText`, `recordOpening` (all `?string`).
  Helper: `isEmpty(): bool`.

### Changed: DTO corrections (breaking)

All changes below were driven by a full audit against the OpenAPI spec.
Any field that was not in the spec has been removed from the corresponding DTO.

- **`EmailAddressesDTO`**: `$bccAddresses`, `$ccAddresses`, `$toAddresses` type changed from
  `array` to `?string`. The `emailAddresses` schema defines these as plain `string` fields
  (comma-separated addresses), not arrays.
  **Breaking**: replace array access with string access; use `getAllAddresses()` to get a
  split + deduplicated `list<string>`.
  `getAllAddresses()` now parses comma-separated values internally.
  `isEmpty()` now checks for null/empty string instead of empty array.

- **`PurchaseOrderDTO::$dropshippingDeliveryNoteFormTexts`**, type changed from `array` to
  `?DropshippingFormTextsDTO`. The spec defines this field as a single embedded object
  (`dropshippingDeliveryNoteFormTextBlockData`), not a collection.
  **Breaking**: access via `->dropshippingDeliveryNoteFormTexts->recordComment` etc.

- **`SalesOrderDTO`**, removed 3 fields that do not exist in the `salesOrder` API schema:
  - `$customerNumber`: not in spec; was denormalised from the linked customer record
  - `$customerName`: not in spec; not defined anywhere in the OpenAPI spec
  - `$customerOrderNumber`: not in spec; correct field is `$orderNumberAtCustomer` (kept)
  **Breaking**: remove all references to these properties.

- **`SalesInvoiceDTO`**, removed 5 fields that do not exist in the `salesInvoice` API schema:
  - `$customerNumber`: not in spec
  - `$partyId`: not in spec for `salesInvoice`
  - `$customerName`: not in spec
  - `$openAmount`: not in spec; open-amount data lives in the `salesOpenItem` endpoint
  - `$currency`: not in spec; use `$recordCurrencyId` to look up the currency
  Removed helper methods that depended on removed fields:
  `getCustomerDisplayName()`, `getOpenAmount()`, `isOpen()`.
  **Breaking**: remove all references to these properties and methods.

- **`QuotationDTO`**, removed 2 fields that do not exist in the `quotation` API schema:
  - `$customerName`: not in spec
  - `$currency`: not in spec; use `$recordCurrencyId`
  **Breaking**: remove all references to these properties.

---

### Added: RecordAddressDTO (correct schema for embedded document addresses)

- **`RecordAddressDTO`**: new DTO mapping the `recordAddress` schema used for embedded
  addresses on sales documents (`deliveryAddress`, `invoiceAddress`, `recordAddress` fields).
  Distinct from `AddressDTO` (`address` schema, 24 fields, with identity) in two key ways:
  - **No identity fields**: no `id`, `version`, `createdDate`, `lastModifiedDate`.
  - **Adds `middleName`**: a field absent from the `address` schema.
  All 18 fields are `?string` (none are required by the API schema):
  `city`, `company`, `company2`, `countryCode`, `firstName`, `globalLocationNumber`,
  `lastName`, `middleName`, `phoneNumber`, `postOfficeBoxCity`, `postOfficeBoxNumber`,
  `postOfficeBoxZipCode`, `salutation`, `state`, `street1`, `street2`, `titleId`, `zipcode`.
  Helper method: `getDisplayLine()`, single-line representation including middle name.

### Changed: RecordAddressDTO adoption in document DTOs (breaking)

- **`SalesOrderDTO`**: `$deliveryAddress`, `$invoiceAddress`, `$recordAddress` type changed
  from `?AddressDTO` to `?RecordAddressDTO`. The API returns the `recordAddress` schema for
  these fields, not the `address` schema; `AddressDTO` was incorrectly hydrating them and
  silently dropping `middleName` while demanding non-nullable id/version/timestamps.
  **Breaking**: any code that typed these as `AddressDTO` must be updated to `RecordAddressDTO`.

- **`SalesInvoiceDTO`**: `$deliveryAddress`, `$recordAddress` type changed from
  `?AddressDTO` to `?RecordAddressDTO`. Same rationale as above.
  **Breaking**: update type hints to `RecordAddressDTO`.

- **`QuotationDTO`**: `$deliveryAddress`, `$invoiceAddress`, `$recordAddress` type changed
  from `?AddressDTO` to `?RecordAddressDTO`. Same rationale.
  **Breaking**: update type hints to `RecordAddressDTO`.

- **`PurchaseOrderDTO`**: `$deliveryAddress`, `$invoiceAddress`, `$recordAddress` type changed
  from `?AddressDTO` to `?RecordAddressDTO`. The `purchaseOrder` schema also uses `recordAddress`
  for all three address fields (confirmed from OpenAPI spec).
  **Breaking**: update type hints to `RecordAddressDTO`.

- **`ShipmentDTO`**: `$invoiceAddress`, `$recipientAddress`, `$shippedFromAddress` type changed
  from `?AddressDTO` to `?RecordAddressDTO`. The `shipment` schema uses `recordAddress` for all
  three address fields (confirmed from OpenAPI spec).
  **Breaking**: update type hints to `RecordAddressDTO`.

- **`AddressDTO`**: class docblock corrected. Now explicitly documents that this DTO is only
  for entries in `$addresses` on party-based DTOs (PartyDTO, CustomerDTO etc.), and links
  to `RecordAddressDTO` for embedded document addresses.

---

### Added: Line Item DTOs

- **`SalesOrderItemDTO`**: typed DTO for `salesOrderItem` entries embedded in `SalesOrderDTO::$orderItems`.
  Mirrors the full `salesOrderItem` schema from the weclapp OpenAPI spec:
  article reference, quantities, unit/pricing, computed amounts (gross/net incl. company-currency
  variants), fulfillment state (shipped, shippedQuantity, invoicedQuantity, returnedQuantity),
  item classification (itemType, invoicingType, positionNumber, groupName, parentItemId),
  manual-override flags, service-period and planning dates, and nested arrays
  (commissionSalesPartners, picks, tasks, reductionAdditionItems, customAttributes).
  Decimal values stored as `?string` to preserve API precision; convenience getters
  (`getQuantity()`, `getUnitPrice()`, `getNetAmount()`, `getGrossAmount()`) return `?float`.
  Helper methods: `isFreeText()`, `isService()`.

- **`SalesInvoiceItemDTO`**: typed DTO for `salesInvoiceItem` entries embedded in `SalesInvoiceDTO::$salesInvoiceItems`.
  Full `salesInvoiceItem` schema including accounting fields (`accountId`, `costTypeId`, `cost2CostCenterId`),
  credit-note linkage (`creditedInvoiceItemId`, `contractItemId`), serial numbers, cost centre items,
  and delivery/shipping dates.
  Helper methods: `isFreeText()`, `isCreditNoteItem()`.

- **`ItemType` enum**, four values from the weclapp API:
  `DEFAULT`, `FREE_TEXT`, `SERVICE`, `SERVICE_QUOTA`.
  Applies to both `SalesOrderItemDTO` and `SalesInvoiceItemDTO`.

- **`InvoicingType` enum**, two values from the weclapp API:
  `EFFORT`, `FIXED_PRICE`.
  Applies to `SalesOrderItemDTO` service positions.

### Changed: Line Item Hydration

- **`SalesOrderDTO::$orderItems`**, type changed from `list<array>` (raw) to `list<SalesOrderItemDTO>`.
  Hydration is automatic: `fromArray()` maps each raw item array through `SalesOrderItemDTO::fromArray()`.
  Existing code reading `$order->orderItems` continues to work; array indexing still works.
  Code that relied on raw associative arrays must be updated to use DTO property access.

- **`SalesInvoiceDTO`**: property renamed from `$invoiceItems` to `$salesInvoiceItems` to match
  the API key (`salesInvoiceItems`). Type changed from `list<array>` to `list<SalesInvoiceItemDTO>`.
  **Breaking change**, any code referencing `$invoice->invoiceItems` must be updated to
  `$invoice->salesInvoiceItems`.

- **`SalesOrderDTO`**: added `getShippingDate()` convenience method.

---

### Added: Document Endpoint Support

- **`DocumentDTO`**: DTO for the `/api/v2/document` response.
  Fields: `id`, `name`, `documentType`, `description`, `entityId`, `entityName`, `documentSize`,
  `mimeType`, `createdDate`, `lastModifiedDate`, `versions` (`list<DocumentVersionDTO>`).
  Helper methods: `isCancellationInvoice()`, `isSalesInvoice()`, `getFileName()`, `getLatestVersion()`.

- **`DocumentVersionDTO`**: DTO for individual version history entries inside a `DocumentDTO`.
  Fields: `id`, `version`, `createdDate`, `lastModifiedDate`, `comment`,
  `documentSize`, `documentVersion`, `userId`.

- **`DocumentType` enum**: 54 document-type constants mirroring the weclapp API.
  Key values:
  - `SalesInvoice` = `SALES_INVOICE`
  - `SalesInvoiceCancellation` = `SALES_INVOICE_CANCELLATION` (cancellation invoice PDF)

- **`DocumentResource`**: new resource registered as `$client->documents()`.
  Methods:
  - `findByEntity(string $entityId, string $entityName, ?QueryBuilder $extra): array<DocumentDTO>`, list all attachments on any entity
  - `findByEntityAndType(string $entityId, string $entityName, DocumentType $type): array<DocumentDTO>`
  - `findCancellationDocument(string $salesInvoiceId): ?DocumentDTO`, find the `SALES_INVOICE_CANCELLATION` attachment
  - `find(string $id): DocumentDTO`, fetch a single document (ID is URL-encoded automatically)
  - `download(string $id): string`, download binary content; handles compound IDs like `salesInvoice.7000002.7000003`
  - `downloadCancellationInvoice(string $salesInvoiceId): ?string`, combined lookup + download
  - `upload(string $entityId, string $entityName, string $name, string $binary, ?DocumentType $type, string $description, string $contentType): DocumentDTO`
  - `uploadVersion(string $id, string $binary, string $comment, string $contentType): DocumentDTO`
  - `update(string $id, array $data): DocumentDTO`
  - `delete(string $id): void`

- **`HttpClient::postUpload()`**, new method for raw binary uploads with custom `Content-Type` header.
  Used internally by `DocumentResource::upload()` and `DocumentResource::uploadVersion()`.

- **`WeclappClient::documents()`**, factory method to create a `DocumentResource` instance.

- **`SalesInvoiceResource::getCancellationPdf(string $salesInvoiceId): ?string`**,
  convenience method that delegates to `DocumentResource::downloadCancellationInvoice()`.
  Internally instantiates a `DocumentResource` via the shared `HttpClient` and `RateLimiter`.

---

### Added: Sales Invoice Enhancements

- **`SalesInvoiceType` enum**, seven values matching the weclapp API:
  `STANDARD_INVOICE`, `CREDIT_NOTE`, `ADVANCE_PAYMENT_INVOICE`, `FINAL_INVOICE`,
  `PART_PAYMENT_INVOICE`, `PREPAYMENT_INVOICE`, `RETAIL_INVOICE`.

- **`SalesInvoiceDTO`**, six new fields:
  - `salesInvoiceType` (`string`): invoice type; `CREDIT_NOTE` identifies cancellation invoices
  - `precedingSalesInvoiceId` (`?string`): for credit notes: ID of the original cancelled invoice
  - `cancellationNumber` (`?string`): for cancelled invoices: CLX-number of the cancellation
  - `paid` (`bool`): `true` if fully paid
  - `paymentStatus` (`?string`): payment status string (e.g. `OPEN`, `PAID`, `CLEARED_WITH_CREDIT_NOTE`)
  - `bookingDate` (`?int`): accounting booking date in epoch milliseconds

  New helper methods:
  - `isCreditNote(): bool`, `true` if `salesInvoiceType === 'CREDIT_NOTE'`
  - `getBookingDate(): ?DateTimeImmutable`
  - `getCustomerDisplayName(): string`, best available inline name
  - `isOpen(): bool`, `true` if `openAmount > 0`

- **`SalesInvoiceResource::findCreditNotes(?QueryBuilder $extra): array`**,
  fetches all invoices where `salesInvoiceType = CREDIT_NOTE`, sorted by creation date descending.

- **`SalesInvoiceResource::findCreditNotesModifiedSince(\DateTimeInterface|int $since): array`**,
  delta-sync shorthand for credit notes.

---

### Fixed

- **`SalesInvoiceStatus` enum**: previous values (`DRAFT`, `OPEN`, `PAID`, `OVERDUE`, `CREDITED`)
  were wrong. Corrected to the actual API values:
  `NEW`, `DOCUMENT_CREATED`, `OPEN_ITEM_CREATED`, `ENTRY_COMPLETED`, `CANCELLED`.

- **`SalesInvoiceDTO` item hydration**: `fromArray()` was reading from key `'invoiceItems'`
  but the API returns `'salesInvoiceItems'`. Fixed to use the correct key.

---

### Added: Document Record DTO Completions

- **`EmailAddressesDTO`**: typed DTO for the `emailAddresses` schema used as e-mail override
  objects in sales orders, invoices, and quotations.
  All 3 fields: `bccAddresses`, `ccAddresses`, `toAddresses` (all `list<string>`).
  Helper methods: `getAllAddresses()`, `isEmpty()`.
  Replaces raw `list<array>` for `deliveryEmailAddresses`, `recordEmailAddresses`,
  `salesInvoiceEmailAddresses`, `salesOrderEmailAddresses` fields.

- **`EcommerceOrderDTO`**: typed DTO for the `ecommerceOrder` schema embedded in
  `SalesOrderDTO::$ecommerceOrder`.
  All 6 fields: `amazonFeedSubmissionId`, `amazonInvoiceUploadSuccess`,
  `amazonSalesChannel`, `easyShipped`, `ecommerceId`, `externalConnectionId`.
  Replaces the previous raw `list<array>` storage.

### Changed: Document DTO Completions

- **`SalesOrderDTO`**: added missing `$dispatchCountryCode` field; changed
  `$deliveryEmailAddresses`, `$recordEmailAddresses`, `$salesInvoiceEmailAddresses` from
  `list<array>` to `?EmailAddressesDTO`; changed `$ecommerceOrder` from
  `list<array>` to `?EcommerceOrderDTO`.

- **`SalesInvoiceDTO`**: added missing `$dispatchCountryCode` field; changed
  `$recordEmailAddresses` from `list<array>` to `?EmailAddressesDTO`.

- **`QuotationDTO`**: added 5 missing fields: `$dispatchCountryCode`,
  `$deliveryEmailAddresses`, `$salesInvoiceEmailAddresses`, `$recordEmailAddresses`,
  `$salesOrderEmailAddresses`. All email address fields typed as `?EmailAddressesDTO`.

---

### Added: Party / Customer / Contact / Supplier DTOs (full 137-field schema)

- **`BankAccountDTO`**: typed DTO for `bankAccount` entries embedded in the `$bankAccounts`
  array of all party-based DTOs (PartyDTO, CustomerDTO, ContactDTO, SupplierDTO).
  All 29 fields of the `bankAccount` schema: identity, `accountHolder`, `accountId`,
  `accountNumber`, `active`, `autoSync`, `automaticProcessing`, `balance` (decimal string),
  `bankCode`, `connectionFailure`, `creditInstitute`, `creditInstituteCity/Street/Zip`,
  `creditLine` (decimal string), `currencyId`, `differentSepaCreditorIdentifier`,
  `enabledForElectronicPaymentTransactions`, `iban`, `incidentalCostsOfMonetaryTrafficAccountId`,
  `incidentalCostsOfMonetaryTrafficTaxId`, `lastDownload`, `primary`, `qrIban`, `qrIdentifier`,
  `swiftBic`. Helper methods: `getBalance()`, `getCreditLine()`, `getLastDownloadAt()`.

- **`OnlineAccountDTO`**: typed DTO for `onlineAccount` entries embedded in `$onlineAccounts`.
  All 7 fields: identity, `accountName`, `accountType`, `url`.

- **`PartyHabitualExporterLetterOfIntentDTO`**: typed DTO for habitual exporter letters of intent
  embedded in `$partyHabitualExporterLettersOfIntent`.
  All 12 fields: identity, `automaticallySuggestInInvoice`, `date`, `fromSupplier`, `invoices` (raw),
  `numberDeclarer`, `numberSupplier`, `totalAmount`, `type`.
  Helper methods: `getTotalAmount()`, `getDate()`.

### Changed: Party DTOs Complete Rewrite (137 fields each)

All four party-based DTOs have been rewritten to cover the complete **137-field** `party` schema
(29 from `abstractParty` + 108 party-specific fields). Every endpoint, `/customer`, `/contact`,
`/supplier`, `/party`, returns the full party payload; the DTOs now match it exactly.

Nested arrays are now typed:
- `$addresses` → `list<AddressDTO>`
- `$bankAccounts` → `list<BankAccountDTO>`
- `$onlineAccounts` → `list<OnlineAccountDTO>`
- `$commissionSalesPartners` → `list<CommissionSalesPartnerDTO>`
- `$partyHabitualExporterLettersOfIntent` → `list<PartyHabitualExporterLetterOfIntentDTO>`
- `$customAttributes` → `list<CustomAttributeDTO>`
- `$contacts`, `$partyEmailAddresses`, `$customerSalesStageHistory`, `$tags`, `$topics` → raw `list<array>`

**`PartyDTO`**, rewritten from 10 to 137 fields.
Added new helper methods: `isCustomer()`, `isSupplier()`, `getDisplayName()`,
`getCustomerCreditLimit()`, `getBirthDate()`, `getConvertedOnDate()`.

**`CustomerDTO`**, rewritten from 31 to 137 fields.

**Breaking changes** (field renames to match exact API keys):
- `$mobile` → `$mobilePhone1`
- `$blocked` → `$customerBlocked`
- `$insolvent` → `$customerInsolvent`
- `$salesChannel` → `$customerSalesChannel`
- `$paymentTermId` → `$customerTermOfPaymentId`

**Removed** fields that do not exist in the `party` schema:
`$active`, `$currencyName`, `$deliveryTermId`, `$responsibleUserUsername`, `$vatRegistrationNumber`.

New helper methods: `isBlocked()`, `getCustomerCreditLimit()`, `getBirthDate()`.

**`ContactDTO`**, rewritten from 22 to 137 fields.

**Breaking changes**:
- `$mobile` → `$mobilePhone1`
- `$customerId` → `$parentPartyId` (ID of the parent organisation)

**Removed** fields that do not exist in the `party` schema: `$active`, `$position`, `$department`.
Migration: use `$personRoleId` instead of `$position`; use `$personDepartmentId` instead of `$department`.

**`SupplierDTO`**, rewritten from 25 to 137 fields.

**Breaking changes**:
- `$mobile` → `$mobilePhone1`
- `$blocked` → `$supplierOrderBlock`
- `$active` → `$supplierActive`
- `$paymentTermId` → `$supplierTermOfPaymentId`

**Removed** fields that do not exist in the `party` schema:
`$currencyName`, `$deliveryTermId`, `$vatRegistrationNumber`.

New helper method: `isActive()`, `getSupplierMinimumPurchaseOrderAmount()`, `getDisplayName()`.

---

### Added: Ticket Resource (full 51-field schema)

- **`TicketDTO`**: typed DTO for the `ticket` schema.
  All 51 fields: identity (`id`, `version`, `createdDate`, `lastModifiedDate`), `ticketNumber`,
  `subject`, `description`, `note`, status/classification (`ticketStatusId`, `ticketTypeId`,
  `ticketCategoryId`, `ticketChannelId`, `ticketPriorityId`, `ticketServiceLevelAgreementId`),
  assignment (`assignedUserId`, `assignedPoolingGroupId`, `responsibleUserId`),
  linked entities (`partyId`, `contactId`, `contractId`, `salesOrderId`, `legacyArticleId`,
  `mail2TicketId`), denormalized contact info (`firstName`, `lastName`, `email`,
  `ccEmailAddresses` as comma-separated string, `phoneNumber`, `mobilePhoneNumber`, `room`,
  `language`), billing/performance (`invoicingStatus`, `performanceRecordedStatus`),
  rating (`ticketRating` enum `STARS_1`–`STARS_5`, `ticketRatingComment`, `ticketRatingDate`),
  public page (`publicPageUuid`, `publicPageExpirationDate`), dates (`finishedDate`,
  `followUpDate`, `solutionDueDate`), boolean flags (`billable`, `billableStatus`,
  `disableEmailTemplates`, `isTemplate`, `legacyTimeAndMaterialTicket`, `resolvedYourIssue`).
  Typed nested arrays: `customAttributes` (`list<CustomAttributeDTO>`).
  Raw arrays: `entityReferences` (linked entity `{entityId, entityName}` objects),
  `tags`, `watchers` (`{id}` objects).
  Helper methods: `isBilled()`, `getContactDisplayName()`, `getRatingStars()` (maps enum to
  int 1–5), `getSolutionDueDate()`, `getFinishedDate()`, `getCreatedAt()`, `getLastModifiedAt()`.

- **`TicketResource`**: new resource registered as `$client->tickets()`.
  Methods:
  - `all(?QueryBuilder $query): list<TicketDTO>`, list all tickets
  - `find(string $id): TicketDTO`, fetch by ID
  - `create(array $data): TicketDTO`, create a ticket
  - `update(string $id, array $data): TicketDTO`, update a ticket
  - `delete(string $id): void`, delete a ticket
  - `findByParty(string $partyId): list<TicketDTO>`, filter by linked party
  - `findByStatus(string $ticketStatusId): list<TicketDTO>`, filter by status
  - `findByAssignedUser(string $userId): list<TicketDTO>`, filter by assigned user
  - `findBySalesOrder(string $salesOrderId): list<TicketDTO>`, filter by linked sales order

- **`WeclappClient::tickets()`**, factory method to create a `TicketResource` instance.

---

### Added: Purchase Order Resource (full 68-field schema)

- **`PurchaseOrderItemDTO`**: typed DTO for `purchaseOrderItem` entries embedded in
  `PurchaseOrderDTO::$purchaseOrderItems`.
  Full inheritance chain resolved (42 fields total): identity, `articleId`, `title`, `description`,
  `descriptionFixed`, `quantity`, `unitId`, `unitPrice`, `unitPriceInCompanyCurrency`,
  `discountPercentage`, computed amounts (gross/net incl. company-currency variants),
  fulfillment state (`invoicedQuantity`, `receivedQuantity`), item classification fields,
  manual override flags, service period dates (`servicePeriodFromDate`, `servicePeriodToDate`),
  purchase-specific fields (`articleSupplySourceId`, `blanketPurchaseOrderId`,
  `blanketPurchaseOrderReleaseId`, `purchaseOrderRequestOfferItemId`, `salesOrderItemId`),
  typed `reductionAdditionItems`, raw `batchSerialNumbers`, typed `customAttributes`.
  Helper methods: `getQuantity()`, `getUnitPrice()`, `getNetAmount()`,
  `getServicePeriodFromDate()`, `getServicePeriodToDate()`.

- **`PurchaseOrderDTO`**: typed DTO for the `purchaseOrder` schema.
  All 68 fields: identity, `purchaseOrderNumber`, `status`, `purchaseOrderType`, `supplierId`,
  `creatorId`, `responsibleUserId`, `description`, `note`, `advancePaymentStatus`,
  commercial fields, currency fields, amount fields, reference fields,
  package tracking fields, country codes, dates (orderDate, plannedDeliveryDate,
  plannedShippingDate, servicePeriodFrom/To, shippingNotificationDate),
  boolean flags (disableRecordEmailingRule, includeCashDiscountInValuationPrice,
  invoiced, paid, received, sentToRecipient), record text fields.
  Embedded addresses: `deliveryAddress`, `invoiceAddress`, `recordAddress` (typed `?AddressDTO`).
  Typed nested arrays: `purchaseOrderItems` (`list<PurchaseOrderItemDTO>`),
  `shippingCostItems` (`list<ShippingCostItemDTO>`), `customAttributes` (`list<CustomAttributeDTO>`).
  Typed email object: `recordEmailAddresses` (`?EmailAddressesDTO`).
  Raw arrays: `statusHistory`, `tags`, `dropshippingDeliveryNoteFormTexts`.
  Helper methods: `isFullyReceived()`, `isFullyInvoiced()`, `getNetAmount()`, `getGrossAmount()`,
  `getOrderDate()`, `getPlannedDeliveryDate()`, `getCreatedAt()`, `getLastModifiedAt()`.

- **`PurchaseOrderResource`**: new resource registered as `$client->purchaseOrders()`.
  Methods:
  - `all(?QueryBuilder $query): list<PurchaseOrderDTO>`, list all purchase orders
  - `find(string $id): PurchaseOrderDTO`, fetch by ID
  - `create(array $data): PurchaseOrderDTO`, create a purchase order
  - `update(string $id, array $data): PurchaseOrderDTO`, update a purchase order
  - `delete(string $id): void`, delete a purchase order
  - `findBySupplier(string $supplierId): list<PurchaseOrderDTO>`, filter by supplier
  - `findBySalesOrder(string $salesOrderId): list<PurchaseOrderDTO>`, filter by linked sales order
  - `getPdf(string $id): string`, download the purchase order PDF
  - `getCancellationSlipPdf(string $id): string`, download the cancellation slip PDF

- **`WeclappClient::purchaseOrders()`**, factory method to create a `PurchaseOrderResource` instance.

---

### Added: Shipment Resource (full 61-field schema)

- **`ParcelDTO`**: typed DTO for `parcel` entries embedded in `ShipmentDTO::$parcels`.
  All 23 fields: identity, `declaredValueAmount` (decimal string), `declaredValueCurrencyId`,
  DHL service flags (`dhlGoGreenPlusService`, `dhlPostalDeliveredDutyPaidService`, `dhlPremiumInternationalService`),
  physical dimensions (`height`, `length`, `width` in mm), `weight` (decimal string),
  `positionNumber`, `reference`, `saturdayDelivery`, `shippingCarrierAddition`, `shippingCarrierId`,
  `shippingLabelsCount`, `trackingId`, `trackingUrl`, `useDeliveryDateAsPreferredDeliveryDate`,
  `customAttributes`. Helper methods: `getWeight()`, `getDeclaredValueAmount()`.

- **`ShipmentItemDTO`**: typed DTO for `shipmentItem` entries embedded in `ShipmentDTO::$shipmentItems`.
  All 30 fields: identity, `addPageBreakBefore`, `articleId`, `description`, `descriptionFixed`,
  `groupName`, `itemType`, `manualQuantity`, `note`, `parentItemId`, `positionNumber`,
  `purchaseOrderItemId`, `quantity` (decimal string), `salesOrderItemId`, `title`, `unitId`,
  return-related fields (`returnAssessmentId`, `returnDescription`, `returnErrorId`, `returnReasonId`,
  `returnRectificationId`), typed `picks` (`list<ItemPickDTO>`), raw return reference arrays,
  `customAttributes`. Helper method: `getQuantity()`.

- **`ShipmentDTO`**: typed DTO for the `shipment` schema.
  All 61 fields: identity, `shipmentNumber`, `status`, `shipmentType`, `mainSalesOrderId`,
  `creatorId`, `responsibleUserId`, `description`, delivery info fields, logistics references,
  declared value / customs fields, package tracking fields, weight/dimensions, label counts,
  record text fields, recipient info, boolean flags, dates.
  Embedded addresses: `invoiceAddress`, `recipientAddress`, `shippedFromAddress` (typed `?AddressDTO`).
  Typed nested arrays: `shipmentItems` (`list<ShipmentItemDTO>`), `parcels` (`list<ParcelDTO>`),
  `customAttributes` (`list<CustomAttributeDTO>`).
  Typed email objects: `recordEmailAddresses`, `salesInvoiceEmailAddresses` (`?EmailAddressesDTO`).
  Raw arrays: `purchaseOrders`, `salesOrders`, `statusHistory`, `tags`.
  Helper methods: `isDispatched()`, `getTrackingUrl()`, `getTotalWeight()`, `getPackageWeight()`,
  `getShippingDate()`, `getDeliveryDate()`, `getCreatedAt()`, `getLastModifiedAt()`.

- **`ShipmentResource`**: new resource registered as `$client->shipments()`.
  Methods:
  - `all(?QueryBuilder $query): list<ShipmentDTO>`, list all shipments
  - `find(string $id): ShipmentDTO`, fetch by ID
  - `create(array $data): ShipmentDTO`, create a shipment
  - `update(string $id, array $data): ShipmentDTO`, update a shipment
  - `delete(string $id): void`, delete a shipment
  - `findBySalesOrder(string $salesOrderId): list<ShipmentDTO>`, filter by source order
  - `findByParty(string $partyId): list<ShipmentDTO>`, filter by recipient party
  - `getDeliveryNotePdf(string $id): string`, download delivery note PDF
  - `getPickingListPdf(string $id): string`, download picking list PDF
  - `getShippingLabelPdf(string $id): string`, download shipping label PDF

- **`WeclappClient::shipments()`**, factory method to create a `ShipmentResource` instance.

### Fixed: SalesInvoiceDTO missing field

- **`SalesInvoiceDTO`**: added missing `$description` field (`?string`). The `salesInvoice`
  API schema includes a description field that was omitted from the DTO.

---

### Added: Webhook DTO / Resource Rewrite (correct API schema)

- **`WebhookEntityName` enum**: new string-backed enum listing known weclapp entity names
  for use as the `entityName` argument when registering webhook subscriptions.
  Cases: `Party`, `Article`, `SalesOrder`, `SalesInvoice`, `Quotation`,
  `PurchaseOrder`, `PurchaseInvoice`, `Shipment`, `Contract`, `Ticket`.

### Changed: Webhook DTO / Resource Rewrite (correct API schema)

- **`WebhookDTO`**: completely rewritten to match the 12-field `webhook` schema.

  **Removed** fields that do not exist in the API:
  `$active` (no such field, use `isActive()` helper which checks `$deactivatedDate`),
  `$eventType` (API uses `entityName` + boolean flags, not combined strings),
  `$description` (no such field),
  `$callbackUrl` (wrong name).

  **Added** all correct API fields:
  `$version` (string, readOnly), `$atCreate` (bool), `$atDelete` (bool), `$atUpdate` (bool),
  `$deactivatedDate` (?int, epoch ms), `$entityName` (string), `$errorMessage` (?string),
  `$requestMethod` (string: "GET"|"POST"), `$url` (string).

  New helper methods:
  - `isActive(): bool`, returns `true` when `$deactivatedDate` is `null`
  - `getDeactivatedAt(): ?DateTimeImmutable`

  **Breaking changes**:
  - `$callbackUrl` removed → use `$url`
  - `$active` removed → use `isActive()`
  - `$eventType` removed → use `$entityName` + `$atCreate`/`$atUpdate`/`$atDelete`
  - `$description` removed (no equivalent in the API)
  - `$version` added (required field, now always populated)

- **`WebhookResource::register()`**, signature completely changed to use correct API parameters.

  **Before** (wrong):
  ```php
  register(string $eventType, string $callbackUrl, ?string $description = null): WebhookDTO
  ```
  **After** (correct):
  ```php
  register(
      string $entityName,
      string $url,
      bool   $atCreate      = false,
      bool   $atUpdate      = false,
      bool   $atDelete      = false,
      string $requestMethod = 'POST',
  ): WebhookDTO
  ```
  Validation: throws `InvalidArgumentException` if no event flag is true, or if `$requestMethod`
  is not `"GET"` or `"POST"`.

- **`WebhookEventType` enum**: marked `@deprecated`. The combined `"entity.action"` string values
  (e.g. `"party.created"`) do not exist in the weclapp API. Use `WebhookEntityName` instead
  and pass the boolean flags `atCreate`/`atUpdate`/`atDelete` separately to `register()`.

---

### Added: Article DTOs (full 1:1 API schema coverage)

- **`ArticleImageDTO`**: typed DTO for `articleImage` entries embedded in `ArticleDTO::$articleImages`.
  Fields: `id`, `version`, `createdDate`, `lastModifiedDate`, `fileName`, `mainImage`.

- **`ArticlePriceDTO`**: typed DTO for `articlePriceWithoutArticleReference` entries in `ArticleDTO::$articlePrices`.
  Fields: `id`, `version`, `createdDate`, `lastModifiedDate`, `lastModifiedByUserId`, `price`,
  `currencyId`, `customerId`, `salesChannel`, `priceScaleType`, `priceScaleValue`,
  `description`, `startDate`, `endDate`, `reductionAdditions` (raw).
  Helper methods: `getPrice()`, `getStartDate()`, `getEndDate()`.

- **`ArticleCalculationPriceDTO`**: typed DTO for `articleCalculationPrice` entries in `ArticleDTO::$articleCalculationPrices`.
  Fields: `id`, `version`, `createdDate`, `lastModifiedDate`, `articleCalculationPriceType`,
  `price`, `salesChannel`, `startDate`, `endDate`.
  Helper methods: `getPrice()`, `getStartDate()`, `getEndDate()`.

- **`ArticleAlternativeQuantityDTO`**: typed DTO for alternative warehouse quantity entries in
  `ArticleDTO::$articleAlternativeQuantities`.
  Fields: `id`, `version`, `createdDate`, `lastModifiedDate`, `warehouseId`,
  `minimumOrderQuantity`, `minimumStockQuantity`, `targetStockQuantity`.

- **`CustomerSpecificArticleAttributesDTO`**: typed DTO for customer-article number mappings in
  `ArticleDTO::$customerArticleNumbers`.
  Fields: `id`, `version`, `createdDate`, `lastModifiedDate`, `customerId`, `customerArticleNumber`.

- **`QuantityConversionDTO`**: typed DTO for unit-of-measure conversion entries in
  `ArticleDTO::$quantityConversions`.
  Fields: `id`, `version`, `createdDate`, `lastModifiedDate`, `createdUserId`, `lastEditedUserId`,
  `unitId`, `conversionQuantity`, `oppositeDirection`.
  Helper method: `getConversionQuantity(): ?float`.

- **`SupplySourceDTO`**: typed DTO for procurement source entries in `ArticleDTO::$supplySources`.
  Fields: `id`, `version`, `createdDate`, `lastModifiedDate`, `articleSupplySourceId`, `positionNumber`.

- **`BillOfMaterialItemDTO`**: typed DTO for BOM component entries used in both
  `ArticleDTO::$productionBillOfMaterialItems` and `ArticleDTO::$salesBillOfMaterialItems`.
  Mirrors both the `billOfMaterial` and `salesBillOfMaterialArticleItem` schemas (structurally identical).
  Fields: `id`, `version`, `createdDate`, `lastModifiedDate`, `articleId`, `quantity`, `positionNumber`.
  Helper method: `getQuantity(): ?float`.

### Changed: Article DTO Complete Rewrite

- **`ArticleDTO`**: rewritten from 21 fields to the full **94-field** `article` schema.
  All nested arrays are now typed via dedicated DTOs:
  - `$articleImages` → `list<ArticleImageDTO>`
  - `$articlePrices` → `list<ArticlePriceDTO>`
  - `$articleCalculationPrices` → `list<ArticleCalculationPriceDTO>`
  - `$articleAlternativeQuantities` → `list<ArticleAlternativeQuantityDTO>`
  - `$customerArticleNumbers` → `list<CustomerSpecificArticleAttributesDTO>`
  - `$quantityConversions` → `list<QuantityConversionDTO>`
  - `$supplySources` → `list<SupplySourceDTO>`
  - `$productionBillOfMaterialItems` → `list<BillOfMaterialItemDTO>`
  - `$salesBillOfMaterialItems` → `list<BillOfMaterialItemDTO>`
  - `$customAttributes` → `list<CustomAttributeDTO>`

  **Breaking changes**, the following fields were renamed to match exact API keys:
  - `$descriptionLong` → `$longText` (API key: `longText`)
  - `$unit` → `$unitId` (API key: `unitId`)
  - `$sellable` → `$availableInSale` (API key: `availableInSale`)

  **Removed** fields that do not exist in the `article` schema:
  `$articleCategoryName`, `$purchasable`, `$stockable`, `$salesPrice`, `$purchasePrice`,
  `$availableStock`, `$reservedStock`.

  New helper methods: `getMainImage(): ?ArticleImageDTO`, `isBillOfMaterial(): bool`.

- **`ArticleCategoryDTO`**: rewritten to match the correct 13-field `articleCategory` schema.

  **Removed** fields that do not exist in the `articleCategory` schema:
  `$active`, `$parentCategoryName`.

  **Added** all missing fields: `$description`, `$imageId`, `$articleAccountingCodeId`,
  `$articleCategoryClassificationId`, `$costTypeId`, `$salesCostCenterId`, `$purchaseCostCenterId`.

  Retained helper: `isRootCategory(): bool`.

---

### The first state of the v2 client

Written as `[1.0.0]` while the rewrite was still on a branch, before it was settled that the
released line had already reached `v1.1.2` and that the rewrite would therefore be `2.0.0`. It
never carried a tag of its own. It is kept as a section because everything above builds on it.

#### Added

- `WeclappClient`: central factory/entry point with PSR-16 cache and PSR-3 logger injection
- `WeclappConfig`: immutable configuration VO; `fromEnv()` and `fromArray()` factory methods
- `AbstractResource`: base class with full CRUD, `listAll()`, `cursor()`, `findModifiedSince()`, `findCreatedSince()`
- `AbstractDTO`: base class with `toArray()` via reflection, typed helper methods
- `RateLimiter`: automatic retry with exponential back-off for HTTP 429 / 5xx
- `QueryBuilder`: fluent DSL for weclapp v2 filter syntax
- Resources: `CustomerResource`, `ContactResource`, `SupplierResource`, `ArticleResource`,
  `ArticleCategoryResource`, `SalesOrderResource`, `SalesInvoiceResource`, `QuotationResource`,
  `PartyResource`, `WebhookResource`
- DTOs: `CustomerDTO`, `ContactDTO`, `SupplierDTO`, `ArticleDTO`, `ArticleCategoryDTO`,
  `SalesOrderDTO`, `SalesInvoiceDTO`, `QuotationDTO`, `PartyDTO`, `WebhookDTO`, `PaginatedResultDTO`
- Enums: `SalesOrderStatus`, `QuotationStatus`, `WebhookEventType`
- `WebhookValidator`: HMAC-SHA256 signature verification
- `ValidationException`: typed exception for HTTP 400 weclapp v2 validation errors
- Legacy v1 wrappers retained as `@deprecated` for backward compatibility

[2.1.0]: https://github.com/MIRAL-Soft/weclapp-php-api/compare/v2.0.0...v2.1.0
[2.0.0]: https://github.com/MIRAL-Soft/weclapp-php-api/compare/v1.1.2...v2.0.0
