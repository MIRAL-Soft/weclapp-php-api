<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Util;

use miralsoft\weclapp\api\Exception\AuthenticationException;
use miralsoft\weclapp\api\Exception\NotFoundException;
use miralsoft\weclapp\api\Exception\OptimisticLockException;
use miralsoft\weclapp\api\Exception\RateLimitException;
use miralsoft\weclapp\api\Exception\ServerException;
use miralsoft\weclapp\api\Exception\ValidationException;
use miralsoft\weclapp\api\Exception\WeclappApiException;

/**
 * Parses raw HTTP responses from the weclapp API.
 *
 * Handles JSON decoding, status-code-based exception mapping,
 * and extraction of paginated result sets.
 *
 * All methods are static: this class is a pure utility with no state.
 */
final class ResponseParser
{
    /**
     * Parse an HTTP response and return the decoded JSON body as an array.
     *
     * Inspects the HTTP status code and throws the appropriate domain exception
     * for any error status (4xx, 5xx).
     *
     * @param int    $statusCode      HTTP status code from the response.
     * @param string $body            Raw response body string.
     * @param string $url             The request URL (included in exception for debugging).
     * @param array<string,string> $headers Response headers (used for Retry-After parsing).
     *
     * @return array<string, mixed> Decoded JSON response.
     *
     * @throws AuthenticationException  On HTTP 401.
     * @throws NotFoundException        On HTTP 404.
     * @throws ValidationException      On HTTP 400 with validation errors.
     * @throws OptimisticLockException  On HTTP 409, unless weclapp names another reason than a
     *                                  version conflict; that raises a WeclappApiException.
     * @throws RateLimitException       On HTTP 429.
     * @throws ServerException          On HTTP 5xx.
     * @throws WeclappApiException      On any other error status.
     */
    public static function parse(
        int $statusCode,
        string $body,
        string $url = '',
        array $headers = [],
    ): array {
        if ($statusCode === 401) {
            throw new AuthenticationException(
                'Authentication failed. Verify that the API token in WeclappConfig is correct.',
                401,
                $url,
                $body,
            );
        }

        if ($statusCode === 404) {
            throw new NotFoundException(
                'The requested resource was not found in weclapp.',
                404,
                $url,
                $body,
            );
        }

        if ($statusCode === 429) {
            $retryAfter = self::parseRetryAfter($headers);
            throw new RateLimitException(
                'Rate limit exceeded. Request will be retried automatically.',
                $retryAfter,
                $url,
                $body,
            );
        }

        if ($statusCode === 409) {
            $reason = self::otherConflictReason($body);

            if ($reason !== null) {
                throw new WeclappApiException($reason, 409, $url, $body);
            }

            throw new OptimisticLockException(
                'Optimistic lock conflict: the record was modified by another process. Re-fetch and retry.',
                409,
                $url,
                $body,
            );
        }

        if ($statusCode === 400) {
            $data   = self::decodeJson($body, $url);
            $errors = (array) ($data['validationErrors'] ?? []);
            $reason = $data['message'] ?? $data['error'] ?? 'Bad request';

            if ($errors === [] && isset($data['error'])) {
                $errors = [$data['error']];
            }

            throw (new ValidationException(
                'Validation failed: ' . (is_string($reason) ? $reason : 'Bad request'),
                400,
                $url,
                $body,
            ))->withErrors(array_map(
                static fn (mixed $error): array => is_array($error) ? $error : ['detail' => $error],
                array_values($errors),
            ));
        }

        if ($statusCode >= 500) {
            throw new ServerException(
                sprintf('weclapp server error (HTTP %d). Please try again later.', $statusCode),
                $statusCode,
                $url,
                $body,
            );
        }

        if ($statusCode >= 400) {
            $data = self::decodeJson($body, $url);
            throw new WeclappApiException(
                $data['message'] ?? sprintf('Unexpected API error (HTTP %d).', $statusCode),
                $statusCode,
                $url,
                $body,
            );
        }

        // HTTP 204 No Content (e.g. DELETE responses)
        if ($statusCode === 204 || trim($body) === '') {
            return [];
        }

        return self::decodeJson($body, $url);
    }

    /**
     * What weclapp gives as the reason for an HTTP 409 that is not a version conflict, or null when
     * it is one.
     *
     * weclapp answers 409 as well when an operation is not possible in the current context, for
     * example "time booking disabled". It names the kind of problem in "type", as a URI whose last
     * segment is the one to evaluate, and has one of its own for version conflicts:
     * "optimistic_lock". An answer that names no type is taken for a version conflict.
     */
    private static function otherConflictReason(string $body): ?string
    {
        $problem = json_decode($body, true);
        $type    = is_array($problem) ? ($problem['type'] ?? null) : null;

        if (!is_string($type) || !str_contains($type, '/errors/') || str_ends_with($type, '/optimistic_lock')) {
            return null;
        }

        $parts = array_filter(
            [$problem['title'] ?? null, $problem['detail'] ?? null],
            static fn (mixed $part): bool => is_string($part) && $part !== '',
        );

        return 'weclapp refused the request (HTTP 409)' . ($parts !== [] ? ': ' . implode(': ', $parts) : '') . '.';
    }

    /**
     * Extract the list of records from a paginated API list response.
     *
     * weclapp list responses wrap items in a "result" key:
     * {"result": [...], "recordCount": 123}
     *
     * @param array<string, mixed> $data Decoded API response.
     * @return list<array<string, mixed>>
     */
    public static function extractList(array $data): array
    {
        /** @var list<array<string, mixed>> */
        return $data['result'] ?? [];
    }

    /**
     * Extract the total record count from an API list or count response.
     *
     * Returns null if the response does not include a total count.
     *
     * @param array<string, mixed> $data Decoded API response.
     */
    public static function extractTotalCount(array $data): ?int
    {
        // weclapp API v2 count endpoint returns {"result": 42} where result is an integer.
        // This differs from the list response where result is an array of records.
        if (isset($data['result']) && is_int($data['result'])) {
            return $data['result'];
        }

        // Legacy / alternative count format {"count": 42}
        if (isset($data['count'])) {
            return (int) $data['count'];
        }

        // List endpoint returns {"result": [...], "recordCount": 42}
        if (isset($data['recordCount'])) {
            return (int) $data['recordCount'];
        }

        return null;
    }

    /**
     * Decode a JSON string into an associative array.
     *
     * @return array<string, mixed>
     *
     * @throws WeclappApiException If JSON is invalid.
     */
    private static function decodeJson(string $body, string $url = ''): array
    {
        $data = json_decode($body, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new WeclappApiException(
                'Failed to decode weclapp API response: ' . json_last_error_msg(),
                0,
                $url,
                $body,
            );
        }

        return is_array($data) ? $data : [];
    }

    /**
     * Parse the Retry-After header value in seconds.
     *
     * Falls back to 60 seconds if the header is missing or invalid.
     *
     * @param array<string, string> $headers
     */
    private static function parseRetryAfter(array $headers): int
    {
        $headerValue = $headers['Retry-After']
            ?? $headers['retry-after']
            ?? '';

        if ($headerValue !== '' && is_numeric($headerValue)) {
            return max(1, (int) $headerValue);
        }

        return 60;
    }
}
