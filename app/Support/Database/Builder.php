<?php

namespace App\Support\Database;

use Cache;
use Illuminate\Database\Query\Builder as QueryBuilder;

class Builder extends QueryBuilder
{
    /**
     * Returns a Unique String that can identify this Query.
     *
     * @return string
     */
    protected function getCacheKey()
    {
        /* @phpstan-ignore-next-line */
        return json_encode([
            $this->toSql() => $this->getBindings(),
        ]);
    }

    /**
     * Run the query as a "select" statement against the connection.
     *
     * @return array
     */
    protected function runSelect()
    {
        return Cache::store('request')
            ->remember($this->getCacheKey(), 1, function () {
                return parent::runSelect();
            });
    }
}
