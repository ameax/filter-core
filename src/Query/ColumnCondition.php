<?php

declare(strict_types=1);

namespace Ameax\FilterCore\Query;

use Illuminate\Contracts\Database\Query\Expression;
use Illuminate\Database\Grammar;

/**
 * Raw condition on one column, for SQL the query builder cannot express
 * (REGEXP, LIKE with ESCAPE).
 *
 * The column is quoted by the grammar that compiles the query; the rest is fixed
 * SQL, so values must stay bindings.
 *
 * @internal
 */
final class ColumnCondition implements Expression
{
    /**
     * @param  literal-string  $condition  SQL after the column, e.g. "REGEXP ?"
     */
    public function __construct(
        private readonly string $column,
        private readonly string $condition,
    ) {}

    public function getValue(Grammar $grammar): string
    {
        return $grammar->wrap($this->column).' '.$this->condition;
    }
}
