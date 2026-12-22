<?php

declare(strict_types=1);

namespace miralsoft\weclapp\api\Query;

/**
 * Enumeration of all filter operators supported by the weclapp API v2.
 *
 * These operators are appended to field names in query strings.
 *
 * @example ?name-eq=Acme&active-eq=true&createdDate-gt=1711400000000
 *
 * @see QueryBuilder::filter()
 */
enum FilterOperator: string
{
    /** Equals: field value must match exactly. Example: ?name-eq=Acme */
    case EQ = '-eq';

    /** Not equals: field value must not match. Example: ?status-ne=CANCELLED */
    case NEQ = '-ne';

    /** Greater than. Example: ?createdDate-gt=1711400000000 */
    case GT = '-gt';

    /** Greater than or equal. Example: ?amount-ge=100 */
    case GTE = '-ge';

    /** Less than. Example: ?amount-lt=500 */
    case LT = '-lt';

    /** Less than or equal. Example: ?amount-le=500 */
    case LTE = '-le';

    /**
     * Case-insensitive contains search (LIKE with wildcards on both sides).
     * Example: ?name-ilike=acme  →  matches "Acme GmbH", "ACME Corp", etc.
     */
    case ILIKE = '-ilike';

    /**
     * Case-sensitive contains search.
     * Example: ?name-like=Acme
     */
    case LIKE = '-like';

    /**
     * Value must be one of the given list, which is sent as a JSON array.
     * Example, before URL encoding: ?status-in=["OPEN","CONFIRMED"]
     */
    case IN = '-in';

    /**
     * Value must not be in the given list, which is sent as a JSON array.
     * Example, before URL encoding: ?status-notin=["CANCELLED","VOID"]
     *
     * The suffix has no hyphen before "in". weclapp ignores an operator it does not know
     * instead of rejecting it, so `-not-in` silently returned unfiltered results until 2.1.0.
     */
    case NOT_IN = '-notin';

    /**
     * Field must be null / not set.
     * No value required. Example: ?deliveryDate-null=true
     *
     * The suffix is `-null`, not `-is-null`; see the note on NOT_IN.
     */
    case IS_NULL = '-null';

    /**
     * Field must not be null.
     * No value required. Example: ?deliveryDate-notnull=true
     *
     * The suffix is `-notnull`, not `-not-null`; see the note on NOT_IN.
     */
    case NOT_NULL = '-notnull';

    /**
     * Returns true if this operator requires no value (IS NULL / NOT NULL).
     */
    public function isUnary(): bool
    {
        return match ($this) {
            self::IS_NULL, self::NOT_NULL => true,
            default                       => false,
        };
    }

    /**
     * Returns true if this operator accepts a list of values (IN / NOT IN).
     */
    public function isList(): bool
    {
        return match ($this) {
            self::IN, self::NOT_IN => true,
            default                => false,
        };
    }
}
