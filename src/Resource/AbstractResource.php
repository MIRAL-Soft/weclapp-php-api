<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Resource;

use DateTimeInterface;
use LogicException;
use miralsoft\weclapp\api\Client\HttpClient;
use miralsoft\weclapp\api\Client\RateLimiter;
use miralsoft\weclapp\api\DTO\AbstractDTO;
use miralsoft\weclapp\api\DTO\PaginatedResultDTO;
use miralsoft\weclapp\api\Exception\NotFoundException;
use miralsoft\weclapp\api\Exception\OptimisticLockException;
use miralsoft\weclapp\api\Exception\ServerException;
use miralsoft\weclapp\api\Exception\WeclappApiException;
use miralsoft\weclapp\api\Query\QueryBuilder;
use miralsoft\weclapp\api\Util\ResponseParser;
use Psr\SimpleCache\CacheInterface;

/**
 * Abstract base class for all weclapp API resource classes.
 *
 * Provides complete CRUD operations (count, find, list, listAll,
 * create, update, delete) and delta-sync helpers (findModifiedSince,
 * findCreatedSince). All operations go through the RateLimiter for
 * automatic HTTP 429 retry handling.
 *
 * Concrete subclasses must define:
 *   - $endpoint:  The API path segment (e.g. "customer", "article").
 *   - $dtoClass:  The fully qualified DTO class name (e.g. CustomerDTO::class).
 *
 * @template T of AbstractDTO
 */
abstract class AbstractResource
{
    /**
     * The API endpoint path segment.
     *
     * @example "customer", "article", "salesOrder"
     */
    protected string $endpoint;

    /**
     * Fully qualified class name of the DTO to hydrate responses into.
     *
     * @var class-string<T>
     *
     * @example \miralsoft\weclapp\api\DTO\CustomerDTO::class
     */
    protected string $dtoClass;

    /**
     * Whether write operations (create / update / delete) are sent with ?dryRun=true.
     *
     * Never mutate this directly: use withDryRun() which returns a clone.
     */
    private bool $dryRun = false;

    /** How long a listAll() result stays in the cache, in seconds. */
    private const CACHE_TTL = 300;

    /**
     * Whether listAll() may store its results in the cache.
     *
     * Off for resources whose records are too sensitive to be written to a shared or on-disk cache
     * without the caller knowing. For any other resource a caller can switch it off with
     * withoutCache().
     */
    protected bool $cacheable = true;

    /**
     * @param HttpClient        $http        HTTP client for making requests.
     * @param RateLimiter       $rateLimiter Handles HTTP 429 retry logic.
     * @param CacheInterface|null $cache     Optional PSR-16 cache for listAll() results.
     */
    public function __construct(
        protected readonly HttpClient $http,
        protected readonly RateLimiter $rateLimiter,
        protected readonly ?CacheInterface $cache = null,
    ) {
    }

    // -------------------------------------------------------------------------
    // Dry-run mode
    // -------------------------------------------------------------------------

    /**
     * Return a copy of this resource with dry-run mode enabled (or disabled).
     *
     * In dry-run mode every write operation (create, update, delete) appends
     * `?dryRun=true` to the request URL. weclapp then validates the payload and
     * executes business logic, but **does not persist any data**.
     *
     * Response behaviour in dry-run mode:
     * - **create / update**: HTTP 200 with the entity body minus the four meta
     *   fields (`id`, `version`, `createdDate`, `lastModifiedDate`). Those fields
     *   will therefore be `null` in the returned DTO, all other fields are
     *   populated as they would be after a real write.
     * - **delete**: HTTP 200 (instead of 204); the body is silently ignored and
     *   `void` is returned, as with a regular delete.
     * - **errors**: identical to a real call, `ValidationException` on 400,
     *   `NotFoundException` on 404, `OptimisticLockException` on 409, etc.
     *
     * The original resource instance is never mutated; a lightweight clone is
     * returned. Call `withDryRun(false)` to get a non-dry-run clone.
     *
     * **Supported endpoints:** generic `POST`, `PUT`, `DELETE`. Read operations
     * (`find`, `list`, `listAll`, etc.) are unaffected and always hit the real API.
     * Special operations for which weclapp has no dry run, such as a document upload,
     * raise a `LogicException` instead of being carried out.
     *
     * @example Validate a new order without persisting it
     * ```php
     * $order = $client->salesOrders()->withDryRun()->create([
     *     'customerId' => 'cust-123',
     *     'orderItems' => [['articleId' => 'art-1', 'quantity' => '2.00']],
     * ]);
     * // $order->id === null (not saved), $order->status is populated
     * ```
     *
     * @example Test whether an update would pass validation
     * ```php
     * try {
     *     $client->customers()->withDryRun()->update($id, ['vatId' => 'INVALID']);
     *     echo 'Update would succeed.';
     * } catch (ValidationException $e) {
     *     echo 'Would fail: ' . implode(', ', array_column($e->getErrors(), 'detail'));
     * }
     * ```
     *
     * @example Verify a delete would not be rejected (e.g. referenced record)
     * ```php
     * try {
     *     $client->articles()->withDryRun()->delete($articleId);
     *     echo 'Safe to delete.';
     * } catch (WeclappApiException $e) {
     *     echo 'Cannot delete: ' . $e->getMessage();
     * }
     * ```
     */
    public function withDryRun(bool $enable = true): static
    {
        $clone          = clone $this;
        $clone->dryRun  = $enable;

        return $clone;
    }

    /**
     * Returns true if this resource instance is operating in dry-run mode.
     */
    public function isDryRun(): bool
    {
        return $this->dryRun;
    }

    /**
     * To be called first by every operation that writes and has no dry run in weclapp.
     *
     * @throws LogicException If this instance is in dry-run mode.
     */
    protected function refuseDryRun(string $operation): void
    {
        if ($this->dryRun) {
            throw new LogicException(
                $operation . '() cannot be tried out: weclapp has no dry run for it. Nothing was sent.'
            );
        }
    }

    /**
     * Return a copy of this resource that neither reads from nor writes to the cache.
     *
     * For records that must not be stored outside weclapp, or for a read that has to be current.
     * The original resource instance is never mutated.
     *
     * @example
     * $customers = $client->customers()->withoutCache()->listAll();
     */
    public function withoutCache(): static
    {
        $clone            = clone $this;
        $clone->cacheable = false;

        return $clone;
    }

    /**
     * Build the URL path segment for a single-record endpoint, with the ID
     * safely URL-encoded.
     *
     * weclapp IDs are normally plain numeric strings, but IDs may originate from
     * external input (webhook payloads, user-supplied references). Encoding
     * prevents characters like `/`, `?`, `#` or `%` from redirecting the request
     * to a different endpoint path or injecting query parameters.
     *
     * @param string $id     The weclapp record ID (raw, un-encoded).
     * @param string $suffix Optional path suffix appended AFTER the encoded ID,
     *                       e.g. '/downloadLatestSalesInvoicePdf'. Must be a
     *                       trusted literal, never user input.
     */
    protected function idPath(string $id, string $suffix = ''): string
    {
        return $this->endpoint . '/id/' . rawurlencode($id) . $suffix;
    }

    /**
     * Returns the total number of records matching the optional filter query.
     *
     * @param QueryBuilder|null $query Optional filters (no pagination/sort needed).
     *
     * @throws WeclappApiException
     */
    public function count(?QueryBuilder $query = null): int
    {
        $q = $this->applyDefaultFilters(clone ($query ?? QueryBuilder::new()));

        $data = $this->rateLimiter->execute(
            fn () => $this->http->get($this->endpoint . '/count', $q->buildForCount())
        );

        return ResponseParser::extractTotalCount($data) ?? 0;
    }

    /**
     * Retrieve a single record by its weclapp ID.
     *
     * @param string $id The weclapp UUID.
     * @return T
     *
     * @throws \miralsoft\weclapp\api\Exception\NotFoundException If the record does not exist.
     * @throws WeclappApiException
     */
    public function find(string $id): AbstractDTO
    {
        $data = $this->rateLimiter->execute(
            fn () => $this->http->get($this->idPath($id))
        );

        return ($this->dtoClass)::fromArray($data);
    }

    /**
     * Fetch the complete raw API response for a single record as a plain array.
     *
     * Unlike find(), this skips DTO mapping and returns every field the API
     * returns, including read-only system fields (e.g. `statusHistory`,
     * `shipped`, `currencyConversionDate`) that are not mapped by the DTO.
     *
     * **Primary use cases:**
     *
     * 1. **Backup before a write operation**: save the complete record state so
     *    that any unintended change can be detected or reversed:
     *    ```php
     *    $backup = $client->articles()->findRaw($id); // complete snapshot
     *    $client->articles()->patch($id, ['name' => $newName]);
     *    // ... if something went wrong, restore:
     *    $current = $client->articles()->findRaw($id);
     *    $restore = array_merge($backup, ['version' => $current['version']]);
     *    $client->articles()->update($id, $restore);
     *    ```
     *    ⚠️ **Optimistic locking:** The `version` field in the snapshot reflects
     *    the state at backup time. If the record was modified between the backup
     *    and the restore call, weclapp rejects the PUT with HTTP 409
     *    (`OptimisticLockException`). Always merge the current `version` into
     *    the backup before calling `update()`, as shown above.
     *
     * 2. **Read-Modify-Write**: used internally by `patch()`,
     *    `SalesOrderResource::addOrderItem()`, `updateOrderItem()`, and
     *    `removeOrderItem()` to ensure the full payload (including all read-only
     *    fields) is always sent back, preventing weclapp's "field absent = reset
     *    to null" behaviour from silently clearing unrelated data.
     *
     * The returned array can be passed directly to `update($id, $raw)` and
     * weclapp will accept it without validation errors, provided the `version`
     * matches the current record version.
     *
     * @param string $id The weclapp UUID of the record to fetch.
     * @return array<string, mixed> Complete raw API response body.
     *
     * @throws \miralsoft\weclapp\api\Exception\NotFoundException If the record does not exist.
     * @throws WeclappApiException
     */
    public function findRaw(string $id): array
    {
        return $this->rateLimiter->execute(
            fn () => $this->http->get($this->idPath($id))
        );
    }

    /**
     * Retrieve a paginated list of records.
     *
     * @param QueryBuilder|null $query Filters, sort order and pagination parameters.
     * @return PaginatedResultDTO<T>
     *
     * @throws WeclappApiException
     */
    public function list(?QueryBuilder $query = null): PaginatedResultDTO
    {
        $q    = $this->applyDefaultFilters(clone ($query ?? QueryBuilder::new()));
        $data = $this->rateLimiter->execute(
            fn () => $this->http->get($this->endpoint, $q->build())
        );

        $rawItems = ResponseParser::extractList($data);
        // No explicit closure return type: with $dtoClass typed class-string<T>,
        // PHPStan infers list<T> here, keeping PaginatedResultDTO generic.
        $items    = array_map(
            fn (array $item) => ($this->dtoClass)::fromArray($item),
            $rawItems
        );

        $total = ResponseParser::extractTotalCount($data) ?? count($items);

        // weclapp list responses carry no reliable total, so "more pages exist" can
        // only be inferred from a full page. When the result count is an exact
        // multiple of pageSize this costs one extra (empty) page request: the
        // unavoidable trade-off without a separate count() round-trip.
        $hasMore = count($items) >= $q->getPageSize();

        return new PaginatedResultDTO(
            items:    $items,
            total:    $total,
            page:     $q->getPage(),
            pageSize: $q->getPageSize(),
            hasMore:  $hasMore,
        );
    }

    /**
     * Retrieve ALL records matching the query, automatically paginating through all pages.
     *
     * If a PSR-16 cache was injected, the result is kept there for 5 minutes, except for resources
     * that hold sensitive records (see $cacheable). Cached results are separate per tenant and token.
     *
     * WARNING: For large datasets this can result in many API requests.
     * Prefer list() with explicit pagination for better control.
     *
     * @param QueryBuilder|null $query Optional filters and sort parameters.
     *                                 Page and pageSize are managed internally.
     * @return list<T>
     *
     * @throws WeclappApiException
     */
    public function listAll(?QueryBuilder $query = null): array
    {
        $cache    = $this->cacheable ? $this->cache : null;
        $cacheKey = $cache !== null ? $this->buildCacheKey('listAll', $query) : '';

        if ($cache !== null && $cache->has($cacheKey)) {
            /** @var list<T>|null $cached */
            $cached = $cache->get($cacheKey);

            // The entry may have expired since has() looked.
            if ($cached !== null) {
                return $cached;
            }
        }

        $all      = [];
        $page     = 1;
        $pageSize = 1000; // Maximum allowed by weclapp API for efficiency

        // Clone the query to avoid mutating the caller's instance
        $q = clone ($query ?? QueryBuilder::new());
        $q->pageSize($pageSize);

        do {
            $q->page($page);
            $result = $this->list($q);
            $all    = array_merge($all, $result->items);
            $page++;
        } while ($result->hasMore);

        if ($cache !== null) {
            $cache->set($cacheKey, $all, self::CACHE_TTL);
        }

        return $all;
    }

    /**
     * Create a new record via the API.
     *
     * Not repeated after a server error (HTTP 5xx): weclapp may have stored the record before the error
     * occurred, and a second attempt would store it twice. Check before trying again.
     *
     * @param array<string, mixed> $data The record data to create.
     * @return T
     *
     * @throws \miralsoft\weclapp\api\Exception\ValidationException If data is invalid.
     * @throws WeclappApiException
     */
    public function create(array $data): AbstractDTO
    {
        $response = $this->rateLimiter->execute(
            fn () => $this->http->post($this->endpoint, $data, $this->dryRun),
            retryServerErrors: $this->dryRun, // a dry run stores nothing, so repeating it is harmless
        );

        return ($this->dtoClass)::fromArray($response);
    }

    /**
     * Update an existing record via the API.
     *
     * Note: weclapp uses optimistic locking via the "version" field.
     * Include the current version in $data to avoid conflicts.
     *
     * Repeated after a server error (HTTP 5xx). If weclapp had already stored the first attempt, the
     * repeat ends in an OptimisticLockException although nobody else changed the record. Its message
     * says so, and getPrevious() returns the ServerException.
     *
     * @param string               $id   The weclapp UUID of the record to update.
     * @param array<string, mixed> $data The fields to update (partial update supported).
     * @return T
     *
     * @throws \miralsoft\weclapp\api\Exception\ValidationException If data is invalid.
     * @throws \miralsoft\weclapp\api\Exception\NotFoundException   If the record does not exist.
     * @throws WeclappApiException
     */
    public function update(string $id, array $data): AbstractDTO
    {
        $serverError = null;

        try {
            $response = $this->rateLimiter->execute($this->noteServerError(
                fn () => $this->http->put($this->idPath($id), $data, $this->dryRun),
                $serverError,
            ));
        } catch (OptimisticLockException $e) {
            if ($serverError === null || $this->dryRun) {
                throw $e;
            }

            throw new OptimisticLockException(
                sprintf(
                    'Version conflict after a repeated update: the first attempt ended in HTTP %d, but may have '
                    . 'been stored. Fetch the record and compare before sending the change again.',
                    $serverError->getStatusCode(),
                ),
                $e->getStatusCode(),
                $e->getRequestUrl(),
                $e->getResponseBody(),
                $serverError,
            );
        }

        return ($this->dtoClass)::fromArray($response);
    }

    /**
     * Safely update one or more fields on an existing record (Read-Modify-Write).
     *
     * Unlike update(), which sends whatever you provide and lets weclapp treat
     * absent fields as "reset to null/default", patch() first fetches the
     * complete raw record from the API, including all read-only system fields
     * such as `statusHistory`, `shipped`, `currencyConversionDate`, etc., then
     * merges your changes on top and submits the full record back via PUT.
     *
     * This means **all** existing field values are preserved; only the keys you
     * explicitly provide in `$fields` are changed.
     *
     * **Shallow merge:** values in `$fields` replace the raw value for that key
     * *wholesale*: there is no deep merge. For nested structures (e.g.
     * `customAttributes`, `orderItems`, address objects) you must pass the
     * complete desired array for that key, or use the dedicated helpers
     * (`setCustomAttribute()`, `addOrderItem()`, …) which handle the merge.
     *
     * **Optimistic locking** is handled automatically: the `version` obtained
     * from the GET response is always used. If another process modifies the
     * record between the GET and the PUT, weclapp returns HTTP 409 and an
     * `OptimisticLockException` is thrown: the caller must re-fetch and retry.
     *
     * `id` and `version` in `$fields` are silently stripped: they are always
     * taken from the live GET response to prevent accidental locking violations.
     *
     * **Dry-run compatible**: works transparently with `withDryRun()`: the GET
     * is always real (to obtain the current state), the PUT is sent with
     * `?dryRun=true` (validated but not persisted).
     *
     * @param string               $id     The weclapp UUID of the record to update.
     * @param array<string, mixed> $fields The fields to change. At least one required.
     * @return T
     *
     * @throws \InvalidArgumentException  If $fields is empty.
     * @throws \miralsoft\weclapp\api\Exception\NotFoundException   If the record does not exist.
     * @throws \miralsoft\weclapp\api\Exception\OptimisticLockException If concurrently modified.
     * @throws WeclappApiException
     *
     * @example Change only the name of an article
     * ```php
     * $article = $client->articles()->patch($id, ['name' => 'Corrected Name']);
     * ```
     *
     * @example Rename a customer without losing any other field
     * ```php
     * $customer = $client->customers()->patch($id, ['company' => 'New GmbH']);
     * ```
     *
     * @example Dry-run: validate the patch without persisting
     * ```php
     * $preview = $client->articles()->withDryRun()->patch($id, ['name' => 'Preview Name']);
     * // $preview->id === '' (not saved), but all computed fields are populated
     * ```
     */
    public function patch(string $id, array $fields): AbstractDTO
    {
        if (empty($fields)) {
            throw new \InvalidArgumentException(
                'patch() requires at least one field to update. Pass a non-empty $fields array.'
            );
        }

        $raw = $this->findRaw($id);

        // id and version must always come from the GET response to honour
        // optimistic locking. Strip them from $fields so the caller cannot
        // accidentally supply a stale version and bypass the concurrency check.
        unset($fields['id'], $fields['version']);

        return $this->update($id, array_merge($raw, $fields));
    }

    /**
     * Set (or replace) a single custom attribute value on an existing record.
     *
     * Uses the same safe Read-Modify-Write strategy as patch(): the complete raw
     * record is fetched first, the matching `customAttributes` entry (identified
     * by `attributeDefinitionId`) is replaced, or appended if not yet present,
     * and the full record is submitted back via PUT. All other fields, including
     * read-only system fields and other custom attributes, are preserved.
     *
     * Build the `$customAttribute` fragment with the typed factories on
     * {@see \miralsoft\weclapp\api\DTO\CustomAttributeDTO}:
     * `string()`, `number()`, `boolean()`, `date()`, `selection()`.
     *
     * **Optimistic locking** and **dry-run** behave exactly as in patch():
     * the GET is always real, the PUT honours `withDryRun()`, and the `version`
     * is always taken from the live GET.
     *
     * @param string               $id              The weclapp UUID of the record.
     * @param array<string, mixed> $customAttribute A single fragment with at least
     *                                              `attributeDefinitionId` plus one value key.
     * @return T
     *
     * @throws \InvalidArgumentException  If `attributeDefinitionId` is missing.
     * @throws \miralsoft\weclapp\api\Exception\NotFoundException   If the record does not exist.
     * @throws \miralsoft\weclapp\api\Exception\OptimisticLockException If concurrently modified.
     * @throws WeclappApiException
     *
     * @example Set a Docbee ticket id on a sales order
     * ```php
     * use miralsoft\weclapp\api\DTO\CustomAttributeDTO;
     *
     * $client->salesOrders()->setCustomAttribute(
     *     $orderId,
     *     CustomAttributeDTO::string($definitionId, 'TICKET-4711')
     * );
     * ```
     */
    public function setCustomAttribute(string $id, array $customAttribute): AbstractDTO
    {
        $definitionId = $customAttribute['attributeDefinitionId'] ?? null;

        if (!is_string($definitionId) || $definitionId === '') {
            throw new \InvalidArgumentException(
                'setCustomAttribute() requires the $customAttribute fragment to contain a '
                . 'non-empty "attributeDefinitionId". Use CustomAttributeDTO::string()/number()/… to build it.'
            );
        }

        $raw   = $this->findRaw($id);
        $attrs = (isset($raw['customAttributes']) && is_array($raw['customAttributes']))
            ? $raw['customAttributes']
            : [];

        $replaced = false;
        foreach ($attrs as $index => $existing) {
            if (($existing['attributeDefinitionId'] ?? null) === $definitionId) {
                $attrs[$index] = $customAttribute;
                $replaced      = true;
                break;
            }
        }

        if (!$replaced) {
            $attrs[] = $customAttribute;
        }

        $raw['customAttributes'] = array_values($attrs);

        return $this->update($id, $raw);
    }

    /**
     * Wraps a request so that a server error it ends in is remembered while it is being repeated.
     *
     * @template R
     * @param callable(): R $request
     * @return callable(): R
     */
    private function noteServerError(callable $request, ?ServerException &$serverError): callable
    {
        return static function () use ($request, &$serverError): mixed {
            try {
                return $request();
            } catch (ServerException $e) {
                $serverError = $e;

                throw $e;
            }
        };
    }

    /**
     * Delete a record by its weclapp ID.
     *
     * Repeated after a server error (HTTP 5xx). If the record is gone by then, it counts as deleted.
     *
     * @param string $id The weclapp UUID of the record to delete.
     *
     * @throws \miralsoft\weclapp\api\Exception\NotFoundException If the record does not exist.
     * @throws WeclappApiException
     */
    public function delete(string $id): void
    {
        $serverError = null;

        try {
            $this->rateLimiter->execute($this->noteServerError(
                fn () => $this->http->delete($this->idPath($id), $this->dryRun),
                $serverError,
            ));
        } catch (NotFoundException $e) {
            if ($serverError === null || $this->dryRun) {
                throw $e;
            }
        }
    }

    /**
     * Retrieve all records modified after the given point in time.
     *
     * This is the recommended approach for delta/incremental sync with external
     * systems. Store the epoch millisecond timestamp of your last sync run and
     * pass it here on the next run to fetch only changed records.
     *
     * @param DateTimeInterface|int $since  A DateTime object or epoch milliseconds.
     * @param QueryBuilder|null     $extra  Additional filters or sort order.
     * @return list<T>
     *
     * @example
     * // First run: note the time BEFORE loading, or changes made while it runs are lost.
     * // Past the cache, whose results may be older than that.
     * $lastSyncMs  = time() * 1000;
     * $customers   = $client->customers()->withoutCache()->listAll();
     *
     * // Subsequent runs: fetch only changed records
     * $changed = $client->customers()->findModifiedSince($lastSyncMs);
     * foreach ($changed as $customer) {
     *     $lastSyncMs = max($lastSyncMs, $customer->lastModifiedDate);
     *     $externalSystem->update($customer);
     * }
     *
     * @throws WeclappApiException
     */
    public function findModifiedSince(DateTimeInterface|int $since, ?QueryBuilder $extra = null): array
    {
        $q = clone ($extra ?? QueryBuilder::new());
        $q->modifiedSince($since)->sortByModified('asc');

        return $this->listAll($q);
    }

    /**
     * Retrieve all records created after the given point in time.
     *
     * @param DateTimeInterface|int $since  A DateTime object or epoch milliseconds.
     * @param QueryBuilder|null     $extra  Additional filters or sort order.
     * @return list<T>
     *
     * @throws WeclappApiException
     */
    public function findCreatedSince(DateTimeInterface|int $since, ?QueryBuilder $extra = null): array
    {
        $q = clone ($extra ?? QueryBuilder::new());
        $q->createdSince($since)->sortByCreated('asc');

        return $this->listAll($q);
    }

    /**
     * Invalidate the PSR-16 cache for this resource's listAll() results.
     *
     * Without an argument every cached result of this endpoint is dropped, filtered ones included,
     * and with them the results of the lookup methods built on listAll(), such as findActive() or
     * findOpen(). Pass the same QueryBuilder you used in listAll() to drop only that one result.
     *
     * Only results of this client's tenant and token are affected.
     *
     * @param QueryBuilder|null $query The query whose cache entry should be removed.
     *                                 Defaults to null (drops every cached result of the endpoint).
     *
     * @throws \Psr\SimpleCache\InvalidArgumentException
     *
     * @example
     * // Clear everything cached for articles:
     * $client->articles()->clearCache();
     *
     * // Clear one filtered result only:
     * $query = QueryBuilder::new()->filterEq('active', true);
     * $client->articles()->clearCache($query);
     */
    public function clearCache(?QueryBuilder $query = null): void
    {
        if ($this->cache === null) {
            return;
        }

        if ($query !== null) {
            $this->cache->delete($this->buildCacheKey('listAll', $query));

            return;
        }

        // PSR-16 cannot delete by prefix. A new generation goes into every key instead, so nothing
        // stored before can be found any more; it expires on its own. The marker itself only has
        // to outlive those entries.
        $this->cache->set($this->cacheGenerationKey(), bin2hex(random_bytes(8)), 2 * self::CACHE_TTL);
    }

    /**
     * Stream all matching records as a memory-efficient generator.
     *
     * Unlike listAll() which loads all pages into memory, cursor() yields
     * DTOs one by one while paginating lazily. Ideal for large datasets.
     *
     * Page size: when no $query is passed, cursor() paginates with pageSize 100.
     * When a $query IS passed, its pageSize is used (QueryBuilder default: 50),
     * set ->pageSize(...) explicitly on the query to control the fetch size.
     *
     * @param QueryBuilder|null $query Optional filters and sort parameters.
     * @return \Generator<int, T>
     *
     * @throws WeclappApiException
     *
     * @example
     * foreach ($client->customers()->cursor() as $customer) {
     *     $crm->sync($customer);
     * }
     */
    public function cursor(?QueryBuilder $query = null): \Generator
    {
        $page = 1;
        $q    = clone ($query ?? QueryBuilder::new()->pageSize(100));

        do {
            $q->page($page);
            $result = $this->list($q);

            foreach ($result->items as $item) {
                yield $item;
            }

            $page++;
        } while ($result->hasMore);
    }

    /**
     * Inject default filters for this resource type.
     *
     * Subclasses can override this to scope all read operations to a specific
     * subset of records. The base implementation is a no-op.
     *
     * Called automatically by count(), list() and cursor(), always receives
     * a fresh clone so the original caller's QueryBuilder is never mutated.
     *
     * @example In CustomerResource:
     *   protected function applyDefaultFilters(QueryBuilder $query): QueryBuilder
     *   {
     *       return $query->filter('customerNumber', FilterOperator::NOT_NULL);
     *   }
     */
    protected function applyDefaultFilters(QueryBuilder $query): QueryBuilder
    {
        return $query;
    }

    /**
     * Build a PSR-16 cache key for the given operation and query.
     *
     * Uses the concrete class name (via static::class) so that different
     * resource types sharing the same API endpoint (e.g. CustomerResource
     * and SupplierResource both on /party) never produce colliding cache keys.
     *
     * The tenant and the token are part of the key, because clients may share one cache and what
     * weclapp returns depends on both. Everything is hashed: that keeps the token out of the cache
     * and the key within the 64 characters PSR-16 guarantees.
     *
     * @param string            $operation The operation name (e.g. "listAll").
     * @param QueryBuilder|null $query     The query builder (used for cache busting on different filters).
     */
    protected function buildCacheKey(string $operation, ?QueryBuilder $query): string
    {
        $generation = $this->cache?->get($this->cacheGenerationKey());

        return $this->hashedCacheKey([
            static::class,
            $operation,
            $query !== null ? $query->build() : 'default',
            is_string($generation) ? $generation : '',
        ]);
    }

    /**
     * Key of the marker that clearCache() renews. One per endpoint, so that clearing the customers
     * also drops cached parties and suppliers, which are the same records.
     */
    private function cacheGenerationKey(): string
    {
        return $this->hashedCacheKey(['generation', $this->endpoint]);
    }

    /**
     * @param list<string> $parts
     */
    private function hashedCacheKey(array $parts): string
    {
        array_unshift($parts, $this->http->cacheScope());

        return 'weclapp.' . substr(hash('sha256', implode("\0", $parts)), 0, 48);
    }
}
