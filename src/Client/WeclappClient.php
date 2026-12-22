<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Client;

use GuzzleHttp\Client as GuzzleClient;
use miralsoft\weclapp\api\Config\WeclappConfig;
use miralsoft\weclapp\api\Resource\AbsenceTypeResource;
use miralsoft\weclapp\api\Resource\AccountingTransactionResource;
use miralsoft\weclapp\api\Resource\ApprovalGroupResource;
use miralsoft\weclapp\api\Resource\ApprovalResource;
use miralsoft\weclapp\api\Resource\ApprovalRuleResource;
use miralsoft\weclapp\api\Resource\ArchivedEmailResource;
use miralsoft\weclapp\api\Resource\ArticleCategoryResource;
use miralsoft\weclapp\api\Resource\ArticleItemGroupResource;
use miralsoft\weclapp\api\Resource\ArticlePriceResource;
use miralsoft\weclapp\api\Resource\ArticleRatingResource;
use miralsoft\weclapp\api\Resource\ArticleResource;
use miralsoft\weclapp\api\Resource\ArticleSupplySourceResource;
use miralsoft\weclapp\api\Resource\AttendanceResource;
use miralsoft\weclapp\api\Resource\BankAccountResource;
use miralsoft\weclapp\api\Resource\BankTransactionResource;
use miralsoft\weclapp\api\Resource\BlanketSalesOrderResource;
use miralsoft\weclapp\api\Resource\BusinessHolidaysResource;
use miralsoft\weclapp\api\Resource\CalendarEventResource;
use miralsoft\weclapp\api\Resource\CalendarResource;
use miralsoft\weclapp\api\Resource\CampaignParticipantResource;
use miralsoft\weclapp\api\Resource\CampaignResource;
use miralsoft\weclapp\api\Resource\CashAccountResource;
use miralsoft\weclapp\api\Resource\CashAccountSheetResource;
use miralsoft\weclapp\api\Resource\CashAccountTransactionResource;
use miralsoft\weclapp\api\Resource\CommentResource;
use miralsoft\weclapp\api\Resource\CommercialLanguageResource;
use miralsoft\weclapp\api\Resource\CompanySizeResource;
use miralsoft\weclapp\api\Resource\ContactResource;
use miralsoft\weclapp\api\Resource\CostCenterResource;
use miralsoft\weclapp\api\Resource\CostTypeResource;
use miralsoft\weclapp\api\Resource\CrmCallCategoryResource;
use miralsoft\weclapp\api\Resource\CrmEventCategoryResource;
use miralsoft\weclapp\api\Resource\CrmEventResource;
use miralsoft\weclapp\api\Resource\CurrencyResource;
use miralsoft\weclapp\api\Resource\CustomAttributeDefinitionResource;
use miralsoft\weclapp\api\Resource\CustomerCategoryResource;
use miralsoft\weclapp\api\Resource\CustomerLeadLossReasonResource;
use miralsoft\weclapp\api\Resource\CustomerResource;
use miralsoft\weclapp\api\Resource\DocumentResource;
use miralsoft\weclapp\api\Resource\EmployeeResource;
use miralsoft\weclapp\api\Resource\ExternalConnectionResource;
use miralsoft\weclapp\api\Resource\FinancialYearResource;
use miralsoft\weclapp\api\Resource\FulfillmentProviderResource;
use miralsoft\weclapp\api\Resource\LeadRatingResource;
use miralsoft\weclapp\api\Resource\LeadSourceResource;
use miralsoft\weclapp\api\Resource\LedgerAccountResource;
use miralsoft\weclapp\api\Resource\LegalFormResource;
use miralsoft\weclapp\api\Resource\MailTemplateResource;
use miralsoft\weclapp\api\Resource\ManufacturerResource;
use miralsoft\weclapp\api\Resource\NotificationResource;
use miralsoft\weclapp\api\Resource\NumberRangeResource;
use miralsoft\weclapp\api\Resource\NumberRangeValueResource;
use miralsoft\weclapp\api\Resource\OpportunityResource;
use miralsoft\weclapp\api\Resource\PartyRatingResource;
use miralsoft\weclapp\api\Resource\PartyResource;
use miralsoft\weclapp\api\Resource\PaymentMethodResource;
use miralsoft\weclapp\api\Resource\PaymentRunItemResource;
use miralsoft\weclapp\api\Resource\PaymentRunResource;
use miralsoft\weclapp\api\Resource\PerformanceRecordResource;
use miralsoft\weclapp\api\Resource\PriceCalculationParameterResource;
use miralsoft\weclapp\api\Resource\ProjectOrderStatusPageResource;
use miralsoft\weclapp\api\Resource\PurchaseInvoiceResource;
use miralsoft\weclapp\api\Resource\PurchaseOpenItemResource;
use miralsoft\weclapp\api\Resource\PurchaseOrderResource;
use miralsoft\weclapp\api\Resource\QuantityUnitResource;
use miralsoft\weclapp\api\Resource\QuotationResource;
use miralsoft\weclapp\api\Resource\RebateResource;
use miralsoft\weclapp\api\Resource\RecordEmailingRuleResource;
use miralsoft\weclapp\api\Resource\RecurringInvoiceResource;
use miralsoft\weclapp\api\Resource\RegionResource;
use miralsoft\weclapp\api\Resource\ReminderResource;
use miralsoft\weclapp\api\Resource\RemotePrintJobResource;
use miralsoft\weclapp\api\Resource\SalesChannelResource;
use miralsoft\weclapp\api\Resource\SalesInvoiceResource;
use miralsoft\weclapp\api\Resource\SalesOpenItemResource;
use miralsoft\weclapp\api\Resource\SalesOrderResource;
use miralsoft\weclapp\api\Resource\SalesStageResource;
use miralsoft\weclapp\api\Resource\SalesTeamResource;
use miralsoft\weclapp\api\Resource\SectorResource;
use miralsoft\weclapp\api\Resource\SepaDirectDebitMandateResource;
use miralsoft\weclapp\api\Resource\ServiceQuotaResource;
use miralsoft\weclapp\api\Resource\ShipmentMethodResource;
use miralsoft\weclapp\api\Resource\ShipmentResource;
use miralsoft\weclapp\api\Resource\ShippingCarrierResource;
use miralsoft\weclapp\api\Resource\SupplierResource;
use miralsoft\weclapp\api\Resource\TagResource;
use miralsoft\weclapp\api\Resource\TaskListResource;
use miralsoft\weclapp\api\Resource\TaskResource;
use miralsoft\weclapp\api\Resource\TaskTemplateResource;
use miralsoft\weclapp\api\Resource\TaxDeterminationRuleResource;
use miralsoft\weclapp\api\Resource\TaxResource;
use miralsoft\weclapp\api\Resource\TermOfPaymentResource;
use miralsoft\weclapp\api\Resource\TicketPoolingGroupResource;
use miralsoft\weclapp\api\Resource\TicketResource;
use miralsoft\weclapp\api\Resource\TimeRecordResource;
use miralsoft\weclapp\api\Resource\TitleResource;
use miralsoft\weclapp\api\Resource\TranslationResource;
use miralsoft\weclapp\api\Resource\UserResource;
use miralsoft\weclapp\api\Resource\UserRoleResource;
use miralsoft\weclapp\api\Resource\WebhookResource;
use miralsoft\weclapp\api\Resource\WorkScheduleProfileResource;
use miralsoft\weclapp\api\Resource\WorkingTimeRuleResource;
use miralsoft\weclapp\api\Util\WebUrlBuilder;
use Psr\Log\LoggerInterface;
use Psr\SimpleCache\CacheInterface;

/**
 * Main entry point for the weclapp PHP API client.
 *
 * Creates and returns all available API resource classes.
 * Inject a PSR-16 cache to enable listAll() caching.
 * Inject a PSR-3 logger to enable request/response tracing.
 *
 * @example Basic usage:
 * $config = new WeclappConfig(tenant: 'miralsoft', token: 'your-token');
 * $client = new WeclappClient($config);
 *
 * $customers = $client->customers()->listAll();
 * $article   = $client->articles()->findByArticleNumber('ART-001');
 *
 * @example From environment variables:
 * $client = new WeclappClient(WeclappConfig::fromEnv());
 *
 * @example With PSR-16 cache (e.g. Symfony Cache):
 * $cache  = new FilesystemAdapter();
 * $client = new WeclappClient($config, cache: $cache);
 *
 * @example With PSR-3 logger (e.g. Monolog):
 * $logger = new Logger('weclapp');
 * $client = new WeclappClient($config, logger: $logger);
 *
 * @example Delta-sync (fetch only changed records since last run):
 * $changed = $client->customers()->findModifiedSince($lastSyncTimestampMs);
 *
 * @example With a custom Guzzle client (e.g. for testing):
 * $mock   = new MockHandler([new Response(200, [], json_encode($fixture))]);
 * $guzzle = new GuzzleClient(['handler' => HandlerStack::create($mock)]);
 * $client = new WeclappClient($config, guzzle: $guzzle);
 */
final class WeclappClient
{
    private readonly HttpClient $http;
    private readonly RateLimiter $rateLimiter;

    /**
     * @param WeclappConfig        $config The API configuration (tenant, token, version).
     * @param CacheInterface|null  $cache  Optional PSR-16 cache for listAll() results.
     *                                     Pass any PSR-16 compliant cache implementation
     *                                     (e.g. Symfony Cache, Laravel Cache, Doctrine Cache).
     * @param GuzzleClient|null    $guzzle Optional Guzzle HTTP client for injection.
     *                                     Defaults to a new client built from $config.
     *                                     Pass a mock client for unit testing.
     * @param LoggerInterface|null $logger Optional PSR-3 logger for request/response tracing.
     *                                     Useful for debugging API calls in development.
     */
    public function __construct(
        WeclappConfig $config,
        private readonly ?CacheInterface $cache = null,
        ?GuzzleClient $guzzle = null,
        ?LoggerInterface $logger = null,
    ) {
        $this->http        = new HttpClient($config, $guzzle, $logger);
        $this->rateLimiter = new RateLimiter($config->getMaxRetries());
    }

    /**
     * Returns the Party resource for resolving partyId references.
     *
     * The party endpoint is the common base entity for customers, suppliers
     * and contacts. Use this to resolve a partyId (e.g. from a salesInvoice)
     * to its customer number and display name without loading the full record.
     *
     * Endpoint: /api/v2/party
     *
     * @example Resolve a partyId from an invoice:
     * $party = $client->parties()->find($invoice->partyId);
     * echo $party->customerNumber; // e.g. "K-10042"
     */
    public function parties(): PartyResource
    {
        return new PartyResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the Customer resource for CRUD and sync operations.
     *
     * Endpoint: /api/v2/customer
     *
     * @example
     * $customer = $client->customers()->find('abc123');
     * $changed  = $client->customers()->findModifiedSince($since);
     */
    public function customers(): CustomerResource
    {
        return new CustomerResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the Contact resource for CRUD operations.
     *
     * Endpoint: /api/v2/contact
     *
     * @example
     * $contacts = $client->contacts()->findByCustomer($customerId);
     */
    public function contacts(): ContactResource
    {
        return new ContactResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the Supplier resource for CRUD operations.
     *
     * Endpoint: /api/v2/supplier
     */
    public function suppliers(): SupplierResource
    {
        return new SupplierResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the Article resource for CRUD operations.
     *
     * Endpoint: /api/v2/article
     *
     * @example
     * $article = $client->articles()->findByArticleNumber('ART-001');
     */
    public function articles(): ArticleResource
    {
        return new ArticleResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the Article Category resource for CRUD operations.
     *
     * Endpoint: /api/v2/articleCategory
     */
    public function articleCategories(): ArticleCategoryResource
    {
        return new ArticleCategoryResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the Sales Order resource for CRUD and PDF operations.
     *
     * Endpoint: /api/v2/salesOrder
     *
     * @example
     * $pdf = $client->salesOrders()->getPdf($orderId);
     * file_put_contents('order.pdf', $pdf);
     */
    public function salesOrders(): SalesOrderResource
    {
        return new SalesOrderResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the Document resource for querying, downloading and uploading attachments.
     *
     * Documents are files attached to weclapp entities (invoices, orders, customers, etc.).
     * They are not embedded in those entities: use findByEntity() to query them.
     *
     * Endpoint: /api/v2/document
     *
     * @example Find and download the cancellation invoice PDF:
     * $pdf = $client->documents()->downloadCancellationInvoice($invoiceId);
     * file_put_contents('CLX-1061.pdf', $pdf);
     *
     * @example List all documents attached to an invoice:
     * $docs = $client->documents()->findByEntity($invoiceId, 'salesInvoice');
     */
    public function documents(): DocumentResource
    {
        return new DocumentResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the Sales Invoice resource for CRUD and PDF operations.
     *
     * Endpoint: /api/v2/salesInvoice
     */
    public function salesInvoices(): SalesInvoiceResource
    {
        return new SalesInvoiceResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the Quotation resource for CRUD and conversion operations.
     *
     * Endpoint: /api/v2/quotation
     *
     * @example
     * $order = $client->quotations()->convertToSalesOrder($quotationId);
     */
    public function quotations(): QuotationResource
    {
        return new QuotationResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the Purchase Order resource for CRUD and PDF operations.
     *
     * Purchase orders are sent to suppliers to order goods or services.
     * Endpoint: /api/v2/purchaseOrder
     *
     * @example
     * $orders = $client->purchaseOrders()->findBySupplier($supplierId);
     * $pdf = $client->purchaseOrders()->getPdf($orderId);
     * file_put_contents('purchase-order.pdf', $pdf);
     */
    public function purchaseOrders(): PurchaseOrderResource
    {
        return new PurchaseOrderResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the Shipment resource for CRUD and PDF operations.
     *
     * Shipments represent outgoing deliveries created from Sales Orders.
     * Endpoint: /api/v2/shipment
     *
     * @example
     * $shipments = $client->shipments()->findBySalesOrder($salesOrderId);
     * $pdf = $client->shipments()->getDeliveryNotePdf($shipment->id);
     * file_put_contents('delivery-note.pdf', $pdf);
     */
    public function shipments(): ShipmentResource
    {
        return new ShipmentResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the Ticket resource for CRUD and support-ticket operations.
     *
     * Tickets track customer support requests, complaints or service work.
     * They can be linked to parties, contacts, contracts and sales orders.
     *
     * Endpoint: /api/v2/ticket
     *
     * @example
     * $tickets = $client->tickets()->findByParty($customerId);
     * $open    = $client->tickets()->findByStatus($openStatusId);
     */
    public function tickets(): TicketResource
    {
        return new TicketResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the Webhook resource for managing event subscriptions.
     *
     * Endpoint: /api/v2/webhook
     *
     * @example
     * $client->webhooks()->register(
     *     entityName: 'party',
     *     url: 'https://my-app.com/weclapp-events',
     *     atCreate: true,
     *     atUpdate: true,
     * );
     */
    public function webhooks(): WebhookResource
    {
        return new WebhookResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the Number Range resource for querying document number series.
     *
     * Number ranges configure the prefix and counter for each document type
     * (invoices, orders, proforma, etc.). Use this to resolve the
     * tenant-specific prefix for proforma invoices before a DATEV export.
     *
     * Endpoint: /api/v2/numberRange (read-only)
     *
     * @example Retrieve the proforma prefix to exclude proforma invoices:
     * $prefix   = $client->numberRanges()->getProformaInvoicePrefix(); // e.g. "PR-"
     * $forDatev = array_filter(
     *     $client->salesInvoices()->listAll(),
     *     fn($inv) => $prefix === null || !str_starts_with($inv->invoiceNumber, $prefix)
     * );
     */
    public function numberRanges(): NumberRangeResource
    {
        return new NumberRangeResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the Number Range Value resource for querying counter configurations.
     *
     * NumberRangeValues hold the concrete prefix, suffix and current counter
     * for a number range. Multiple values can exist per range (e.g. per sales
     * channel or validity period).
     *
     * Endpoint: /api/v2/numberRangeValue (read-only)
     *
     * @example
     * $values = $client->numberRangeValues()->findByNumberRange($rangeId);
     * foreach ($values as $value) {
     *     echo $value->prefix . ' (active: ' . ($value->isCurrentlyActive() ? 'yes' : 'no') . ')';
     * }
     */
    public function numberRangeValues(): NumberRangeValueResource
    {
        return new NumberRangeValueResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the Quantity Unit resource for reading and managing units of measure.
     *
     * Units define the unit of measure used on order and invoice line items
     * (e.g. "h" for Stunde, "Stk." for Stück, "Lizenz"). Time-based units
     * additionally carry a timeUnitAmount (in seconds) which can be used to
     * convert tracked time into a billable quantity for time-sync workflows.
     *
     * Endpoint: /api/v2/unit
     *
     * @example Populate a time-unit dropdown for a setup UI:
     * $units = $client->quantityUnits()->findTimeUnits();
     * foreach ($units as $unit) {
     *     // $unit->name           → "h"
     *     // $unit->description    → "Stunde"
     *     // $unit->timeUnitAmount → 3600  (seconds)
     *     // $unit->getMilliseconds() → 3_600_000
     * }
     *
     * @example Check availability (used by Docbee Exporter as fail-soft guard):
     * if (method_exists($client, 'quantityUnits')) {
     *     $units = $client->quantityUnits()->findTimeUnits();
     * }
     */
    public function quantityUnits(): QuantityUnitResource
    {
        return new QuantityUnitResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the Custom Attribute Definition resource for managing user-defined fields.
     *
     * Custom attribute definitions describe user-defined fields (the "schema":
     * key, label, type, applicable entities). The concrete values live on each
     * entity instance as `customAttributes` and are read via the entity DTO
     * (`getCustomAttribute()` / `getCustomAttributeValue()`) or written via the
     * entity resource (`setCustomAttribute()` / `create([... 'customAttributes' => ...])`).
     *
     * Endpoint: /api/v2/customAttributeDefinition
     *
     * @example Ensure a field exists (idempotent), then set and read a value:
     * ```php
     * use miralsoft\weclapp\api\DTO\CustomAttributeDTO;
     * use miralsoft\weclapp\api\Enum\CustomAttributeEntityType;
     * use miralsoft\weclapp\api\Enum\CustomAttributeType;
     *
     * $def = $client->customAttributeDefinitions()->ensure(
     *     CustomAttributeEntityType::SalesOrder,
     *     'docbeeTicketId',
     *     'Docbee Ticket ID',
     *     CustomAttributeType::String,
     * );
     *
     * // Atomic create with value
     * $order = $client->salesOrders()->create([
     *     'customerId'       => $customerId,
     *     'customAttributes' => [CustomAttributeDTO::string($def->id, 'TICKET-4711')],
     * ]);
     *
     * // Read it back
     * $ticketId = $order->getCustomAttributeValue($def->id); // "TICKET-4711"
     * ```
     */
    public function customAttributeDefinitions(): CustomAttributeDefinitionResource
    {
        return new CustomAttributeDefinitionResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the Recurring Invoice resource (read-only).
     *
     * Recurring invoices are the templates weclapp uses to generate sales invoices
     * at a fixed interval: the authoritative source for a managed-service
     * contract's billing cadence (monthly, yearly, …) and the billed
     * positions/quantities/amounts per customer.
     *
     * The endpoint is read-only (weclapp returns HTTP 405 for POST/PUT/DELETE).
     *
     * Endpoint: /api/v2/recurringInvoice
     *
     * @example Read the billing interval and next run of a customer's recurring invoices:
     * ```php
     * $zone = new DateTimeZone('Europe/Berlin');   // the tenant's; dates come in UTC
     * foreach ($client->recurringInvoices()->findByCustomer($customerId) as $ri) {
     *     echo $ri->getCadenceLabel();              // "every 1 MONTHLY"
     *     echo $ri->getNextInvoiceDate()?->setTimezone($zone)->format('Y-m-d');
     *     foreach ($ri->recurringInvoiceItems as $item) {
     *         echo $item->title . ' × ' . $item->getQuantity();
     *     }
     * }
     *
     * // Delta-sync
     * $changed = $client->recurringInvoices()->findModifiedSince($lastSyncMs);
     * ```
     */
    public function recurringInvoices(): RecurringInvoiceResource
    {
        return new RecurringInvoiceResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Build the canonical browser (web UI) deep link for an entity.
     *
     * Pure URL builder: no HTTP call, no auth parameters. Produces the link
     * that opens the entity's detail page in the weclapp web UI, e.g. to store
     * a clickable cross-link in an external system.
     *
     * Format: `https://{tenant}.weclapp.com/app/{segment}/{id}` (verified live).
     *
     * Typed convenience wrappers exist on the resources
     * (`salesOrders()->webUrl($id)`, `salesInvoices()->webUrl($id)`).
     *
     * @param string $entityName API entity name, e.g. "salesOrder", "salesInvoice".
     *                          See WebUrlBuilder::supportedEntities() for the list.
     * @param string $id         The weclapp entity id (the DTO `id`).
     *
     * @throws \InvalidArgumentException If the entity name is unsupported or the id is empty.
     *
     * @example
     * $url = $client->webUrl('salesOrder', $order->id);
     * // "https://miralsoft.weclapp.com/app/sales-order/7000006"
     */
    public function webUrl(string $entityName, string $id): string
    {
        return WebUrlBuilder::build($this->http->getWebBaseUrl(), $entityName, $id);
    }

    /**
     * Returns the resource for the `companySize` lookup table: size brackets an organisation can be classified into.
     *
     * Endpoint: /api/v2/companySize
     *
     * @example
     * $map = $client->companySizes()->asMap();   // id => name, for resolving a raw id
     */
    public function companySizes(): CompanySizeResource
    {
        return new CompanySizeResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for the `customerCategory` lookup table: categories a customer can be assigned to.
     *
     * Endpoint: /api/v2/customerCategory
     *
     * @example
     * $map = $client->customerCategories()->asMap();   // id => name, for resolving a raw id
     */
    public function customerCategories(): CustomerCategoryResource
    {
        return new CustomerCategoryResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for the `leadRating` lookup table: ratings expressing how promising a lead is.
     *
     * Endpoint: /api/v2/leadRating
     *
     * @example
     * $map = $client->leadRatings()->asMap();   // id => name, for resolving a raw id
     */
    public function leadRatings(): LeadRatingResource
    {
        return new LeadRatingResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for the `leadSource` lookup table: where a lead came from.
     *
     * Endpoint: /api/v2/leadSource
     *
     * @example
     * $map = $client->leadSources()->asMap();   // id => name, for resolving a raw id
     */
    public function leadSources(): LeadSourceResource
    {
        return new LeadSourceResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for the `legalForm` lookup table: legal forms of an organisation, such as "GmbH".
     *
     * Endpoint: /api/v2/legalForm
     *
     * @example
     * $map = $client->legalForms()->asMap();   // id => name, for resolving a raw id
     */
    public function legalForms(): LegalFormResource
    {
        return new LegalFormResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for the `sector` lookup table: industry sectors a party belongs to.
     *
     * Endpoint: /api/v2/sector
     *
     * @example
     * $map = $client->sectors()->asMap();   // id => name, for resolving a raw id
     */
    public function sectors(): SectorResource
    {
        return new SectorResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for the `title` lookup table: forms of address such as "Dr.".
     *
     * Endpoint: /api/v2/title
     *
     * @example
     * $map = $client->titles()->asMap();   // id => name, for resolving a raw id
     */
    public function titles(): TitleResource
    {
        return new TitleResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `tax`: tax rates with the ledger accounts they post to.
     *
     * Endpoint: /api/v2/tax
     */
    public function taxes(): TaxResource
    {
        return new TaxResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `currency`: currencies the tenant invoices and purchases in.
     *
     * Endpoint: /api/v2/currency
     */
    public function currencies(): CurrencyResource
    {
        return new CurrencyResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `commercialLanguage`: languages documents can be issued in.
     *
     * Endpoint: /api/v2/commercialLanguage
     */
    public function commercialLanguages(): CommercialLanguageResource
    {
        return new CommercialLanguageResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `paymentMethod`: ways a document can be paid.
     *
     * Endpoint: /api/v2/paymentMethod
     */
    public function paymentMethods(): PaymentMethodResource
    {
        return new PaymentMethodResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `region`: sales regions a party can be assigned to.
     *
     * Endpoint: /api/v2/region
     */
    public function regions(): RegionResource
    {
        return new RegionResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `termOfPayment`: payment terms: when a document falls due.
     *
     * Endpoint: /api/v2/termOfPayment
     */
    public function termsOfPayment(): TermOfPaymentResource
    {
        return new TermOfPaymentResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `shippingCarrier`: carriers with their parcel defaults.
     *
     * Endpoint: /api/v2/shippingCarrier
     */
    public function shippingCarriers(): ShippingCarrierResource
    {
        return new ShippingCarrierResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `user`: user accounts, what every responsibleUserId points at.
     *
     * Endpoint: /api/v2/user
     */
    public function users(): UserResource
    {
        return new UserResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `bankAccount`: the tenant's own bank accounts.
     *
     * Endpoint: /api/v2/bankAccount
     */
    public function bankAccounts(): BankAccountResource
    {
        return new BankAccountResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `bankTransaction`: movements on those accounts, as the bank delivered them.
     *
     * Endpoint: /api/v2/bankTransaction
     */
    public function bankTransactions(): BankTransactionResource
    {
        return new BankTransactionResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `ledgerAccount`: the chart of accounts every posting references.
     *
     * Endpoint: /api/v2/ledgerAccount
     */
    public function ledgerAccounts(): LedgerAccountResource
    {
        return new LedgerAccountResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `financialYear`: financial years with their accounting periods.
     *
     * Endpoint: /api/v2/financialYear
     */
    public function financialYears(): FinancialYearResource
    {
        return new FinancialYearResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `salesOpenItem`: receivables, with what is still outstanding on each.
     *
     * Endpoint: /api/v2/salesOpenItem
     */
    public function salesOpenItems(): SalesOpenItemResource
    {
        return new SalesOpenItemResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `accountingTransaction`: the journal, with the posting lines of every entry.
     *
     * Endpoint: /api/v2/accountingTransaction
     */
    public function accountingTransactions(): AccountingTransactionResource
    {
        return new AccountingTransactionResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `cashAccount`: cash registers.
     *
     * Endpoint: /api/v2/cashAccount
     */
    public function cashAccounts(): CashAccountResource
    {
        return new CashAccountResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `cashAccountSheet`: the sheets a cash register is divided into.
     *
     * Endpoint: /api/v2/cashAccountSheet
     */
    public function cashAccountSheets(): CashAccountSheetResource
    {
        return new CashAccountSheetResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `cashAccountTransaction`: movements booked on a register sheet.
     *
     * Endpoint: /api/v2/cashAccountTransaction
     */
    public function cashAccountTransactions(): CashAccountTransactionResource
    {
        return new CashAccountTransactionResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `articleRating`: the grades an article can be given.
     *
     * Endpoint: /api/v2/articleRating
     */
    public function articleRatings(): ArticleRatingResource
    {
        return new ArticleRatingResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `partyRating`: the grades a customer or supplier can be given.
     *
     * Endpoint: /api/v2/partyRating
     */
    public function partyRatings(): PartyRatingResource
    {
        return new PartyRatingResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `salesStage`: the stages of the sales pipeline.
     *
     * Endpoint: /api/v2/salesStage
     */
    public function salesStages(): SalesStageResource
    {
        return new SalesStageResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `crmCallCategory`: how a logged phone call is classified.
     *
     * Endpoint: /api/v2/crmCallCategory
     */
    public function crmCallCategories(): CrmCallCategoryResource
    {
        return new CrmCallCategoryResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `crmEventCategory`: how a CRM appointment is classified.
     *
     * Endpoint: /api/v2/crmEventCategory
     */
    public function crmEventCategories(): CrmEventCategoryResource
    {
        return new CrmEventCategoryResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `customerLeadLossReason`: why a lead was given up.
     *
     * Endpoint: /api/v2/customerLeadLossReason
     */
    public function customerLeadLossReasons(): CustomerLeadLossReasonResource
    {
        return new CustomerLeadLossReasonResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `articlePrice`: article sales prices, read without their article.
     *
     * Endpoint: /api/v2/articlePrice
     */
    public function articlePrices(): ArticlePriceResource
    {
        return new ArticlePriceResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `articleSupplySource`: what a supplier offers, with their prices and lead time.
     *
     * Endpoint: /api/v2/articleSupplySource
     */
    public function articleSupplySources(): ArticleSupplySourceResource
    {
        return new ArticleSupplySourceResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `translation`: the tenant's translatable phrases, per locale.
     *
     * Endpoint: /api/v2/translation
     */
    public function translations(): TranslationResource
    {
        return new TranslationResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `taxDeterminationRule`: the rules that decide which tax rate a record gets.
     *
     * Endpoint: /api/v2/taxDeterminationRule
     */
    public function taxDeterminationRules(): TaxDeterminationRuleResource
    {
        return new TaxDeterminationRuleResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `fulfillmentProvider`: who picks, packs and ships.
     *
     * Endpoint: /api/v2/fulfillmentProvider
     */
    public function fulfillmentProviders(): FulfillmentProviderResource
    {
        return new FulfillmentProviderResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `notification`: the messages weclapp raised for this user.
     *
     * Endpoint: /api/v2/notification
     */
    public function notifications(): NotificationResource
    {
        return new NotificationResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `reminder`: the notes weclapp brings back at a chosen time.
     *
     * Endpoint: /api/v2/reminder
     */
    public function reminders(): ReminderResource
    {
        return new ReminderResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `mailTemplate`: the reusable templates for emails and letters.
     *
     * Endpoint: /api/v2/mailTemplate
     */
    public function mailTemplates(): MailTemplateResource
    {
        return new MailTemplateResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `userRole`: the named sets of permissions granted to users.
     *
     * Endpoint: /api/v2/userRole
     */
    public function userRoles(): UserRoleResource
    {
        return new UserRoleResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `employee`: the personnel records behind the user accounts.
     *
     * Endpoint: /api/v2/employee
     */
    public function employees(): EmployeeResource
    {
        return new EmployeeResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `businessHolidays`: the calendars of days that are not worked.
     *
     * Endpoint: /api/v2/businessHolidays
     */
    public function businessHolidays(): BusinessHolidaysResource
    {
        return new BusinessHolidaysResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `workScheduleProfile`: the weekly patterns of working hours.
     *
     * Endpoint: /api/v2/workScheduleProfile
     */
    public function workScheduleProfiles(): WorkScheduleProfileResource
    {
        return new WorkScheduleProfileResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `ticketPoolingGroup`: the groups of users who share tickets.
     *
     * Endpoint: /api/v2/ticketPoolingGroup
     */
    public function ticketPoolingGroups(): TicketPoolingGroupResource
    {
        return new TicketPoolingGroupResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `absenceType`.
     *
     * A kind of absence, such as leave or sickness, and how it counts.
     *
     * Endpoint: /api/v2/absenceType
     */
    public function absenceTypes(): AbsenceTypeResource
    {
        return new AbsenceTypeResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `approval`.
     *
     * One approval process on one record, with the state of each approver.
     *
     * Endpoint: /api/v2/approval
     */
    public function approvals(): ApprovalResource
    {
        return new ApprovalResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `approvalGroup`.
     *
     * A named group of users who can approve.
     *
     * Endpoint: /api/v2/approvalGroup
     */
    public function approvalGroups(): ApprovalGroupResource
    {
        return new ApprovalGroupResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `approvalRule`.
     *
     * A rule saying which event needs whose approval.
     *
     * Endpoint: /api/v2/approvalRule
     */
    public function approvalRules(): ApprovalRuleResource
    {
        return new ApprovalRuleResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `archivedEmail`.
     *
     * An email weclapp has archived against a record.
     *
     * Endpoint: /api/v2/archivedEmail
     */
    public function archivedEmails(): ArchivedEmailResource
    {
        return new ArchivedEmailResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `articleItemGroup`.
     *
     * A named set of articles with quantities.
     *
     * Endpoint: /api/v2/articleItemGroup
     */
    public function articleItemGroups(): ArticleItemGroupResource
    {
        return new ArticleItemGroupResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `attendance`.
     *
     * One stretch of attendance of an employee, with its breaks.
     *
     * Endpoint: /api/v2/attendance
     */
    public function attendances(): AttendanceResource
    {
        return new AttendanceResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `blanketSalesOrder`.
     *
     * A blanket order for one article, released in parts.
     *
     * Endpoint: /api/v2/blanketSalesOrder
     */
    public function blanketSalesOrders(): BlanketSalesOrderResource
    {
        return new BlanketSalesOrderResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `calendar`.
     *
     * A calendar and who it is shared with.
     *
     * Endpoint: /api/v2/calendar
     */
    public function calendars(): CalendarResource
    {
        return new CalendarResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `calendarEvent`.
     *
     * One entry in a calendar, with its attendees.
     *
     * Endpoint: /api/v2/calendarEvent
     */
    public function calendarEvents(): CalendarEventResource
    {
        return new CalendarEventResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `campaign`.
     *
     * A marketing campaign, with what it is expected to cost and bring in.
     *
     * Endpoint: /api/v2/campaign
     */
    public function campaigns(): CampaignResource
    {
        return new CampaignResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `campaignParticipant`.
     *
     * The link between a campaign and one party.
     *
     * Endpoint: /api/v2/campaignParticipant
     */
    public function campaignParticipants(): CampaignParticipantResource
    {
        return new CampaignParticipantResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `comment`.
     *
     * A comment on a record.
     *
     * Endpoint: /api/v2/comment
     */
    public function comments(): CommentResource
    {
        return new CommentResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `costCenter`.
     *
     * A cost center.
     *
     * Endpoint: /api/v2/costCenter
     */
    public function costCenters(): CostCenterResource
    {
        return new CostCenterResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `costType`.
     *
     * A cost type.
     *
     * Endpoint: /api/v2/costType
     */
    public function costTypes(): CostTypeResource
    {
        return new CostTypeResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `crmEvent`.
     *
     * A logged contact with a party, such as a call or a letter.
     *
     * Endpoint: /api/v2/crmEvent
     */
    public function crmEvents(): CrmEventResource
    {
        return new CrmEventResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `externalConnection`.
     *
     * A connection to an outside system, such as a web shop.
     *
     * Endpoint: /api/v2/externalConnection
     */
    public function externalConnections(): ExternalConnectionResource
    {
        return new ExternalConnectionResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `manufacturer`.
     *
     * A manufacturer of articles.
     *
     * Endpoint: /api/v2/manufacturer
     */
    public function manufacturers(): ManufacturerResource
    {
        return new ManufacturerResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `opportunity`.
     *
     * A sales opportunity on its way through the pipeline.
     *
     * Endpoint: /api/v2/opportunity
     */
    public function opportunities(): OpportunityResource
    {
        return new OpportunityResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `paymentRun`.
     *
     * A payment run with the payments it is made of.
     *
     * Endpoint: /api/v2/paymentRun
     */
    public function paymentRuns(): PaymentRunResource
    {
        return new PaymentRunResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `paymentRunItem`.
     *
     * One payment within a payment run.
     *
     * Endpoint: /api/v2/paymentRunItem
     */
    public function paymentRunItems(): PaymentRunItemResource
    {
        return new PaymentRunItemResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `performanceRecord`.
     *
     * A record of work performed for a customer.
     *
     * Endpoint: /api/v2/performanceRecord
     */
    public function performanceRecords(): PerformanceRecordResource
    {
        return new PerformanceRecordResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `priceCalculationParameter`.
     *
     * The surcharges and margins a sales price is calculated with.
     *
     * Endpoint: /api/v2/priceCalculationParameter
     */
    public function priceCalculationParameters(): PriceCalculationParameterResource
    {
        return new PriceCalculationParameterResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `projectOrderStatusPage`.
     *
     * What the status page of a project order shows.
     *
     * Endpoint: /api/v2/projectOrderStatusPage
     */
    public function projectOrderStatusPages(): ProjectOrderStatusPageResource
    {
        return new ProjectOrderStatusPageResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `purchaseInvoice`.
     *
     * An invoice received from a supplier, with its items.
     *
     * Endpoint: /api/v2/purchaseInvoice
     */
    public function purchaseInvoices(): PurchaseInvoiceResource
    {
        return new PurchaseInvoiceResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `purchaseOpenItem`.
     *
     * A payable, with what is still outstanding on it.
     *
     * Endpoint: /api/v2/purchaseOpenItem
     */
    public function purchaseOpenItems(): PurchaseOpenItemResource
    {
        return new PurchaseOpenItemResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `rebate`.
     *
     * A rebate or surcharge, optionally limited to a customer, a channel or a period.
     *
     * Endpoint: /api/v2/rebate
     */
    public function rebates(): RebateResource
    {
        return new RebateResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `recordEmailingRule`.
     *
     * A rule saying which event sends which email.
     *
     * Endpoint: /api/v2/recordEmailingRule
     */
    public function recordEmailingRules(): RecordEmailingRuleResource
    {
        return new RecordEmailingRuleResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `remotePrintJob`.
     *
     * A document sent to a printer through weclapp OS.
     *
     * Endpoint: /api/v2/remotePrintJob
     */
    public function remotePrintJobs(): RemotePrintJobResource
    {
        return new RemotePrintJobResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `salesChannel`.
     *
     * The sales channels the tenant has switched on.
     *
     * Endpoint: /api/v2/salesChannel
     */
    public function salesChannels(): SalesChannelResource
    {
        return new SalesChannelResource($this->http, $this->rateLimiter);
    }

    /**
     * Returns the resource for `salesTeam`.
     *
     * A named team of users in sales.
     *
     * Endpoint: /api/v2/salesTeam
     */
    public function salesTeams(): SalesTeamResource
    {
        return new SalesTeamResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `sepaDirectDebitMandate`.
     *
     * A SEPA direct debit mandate.
     *
     * Endpoint: /api/v2/sepaDirectDebitMandate
     */
    public function sepaDirectDebitMandates(): SepaDirectDebitMandateResource
    {
        return new SepaDirectDebitMandateResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `serviceQuota`.
     *
     * A prepaid amount of service time a customer can draw on.
     *
     * Endpoint: /api/v2/serviceQuota
     */
    public function serviceQuotas(): ServiceQuotaResource
    {
        return new ServiceQuotaResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `shipmentMethod`.
     *
     * A way of shipping.
     *
     * Endpoint: /api/v2/shipmentMethod
     */
    public function shipmentMethods(): ShipmentMethodResource
    {
        return new ShipmentMethodResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `tag`.
     *
     * A tag that can be put on records.
     *
     * Endpoint: /api/v2/tag
     */
    public function tags(): TagResource
    {
        return new TagResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `task`.
     *
     * A task, with its assignees and what it refers to.
     *
     * Endpoint: /api/v2/task
     */
    public function tasks(): TaskResource
    {
        return new TaskResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `taskList`.
     *
     * A named list of tasks.
     *
     * Endpoint: /api/v2/taskList
     */
    public function taskLists(): TaskListResource
    {
        return new TaskListResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `taskTemplate`.
     *
     * A template tasks are created from.
     *
     * Endpoint: /api/v2/taskTemplate
     */
    public function taskTemplates(): TaskTemplateResource
    {
        return new TaskTemplateResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `timeRecord`.
     *
     * Time booked by a user on a task, a ticket or an order.
     *
     * Endpoint: /api/v2/timeRecord
     */
    public function timeRecords(): TimeRecordResource
    {
        return new TimeRecordResource($this->http, $this->rateLimiter, $this->cache);
    }

    /**
     * Returns the resource for `workingTimeRule`.
     *
     * A rule limiting working time, with the breaks it requires.
     *
     * Endpoint: /api/v2/workingTimeRule
     */
    public function workingTimeRules(): WorkingTimeRuleResource
    {
        return new WorkingTimeRuleResource($this->http, $this->rateLimiter, $this->cache);
    }
}
