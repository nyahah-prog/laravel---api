<?php

namespace App\Http\Filters;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

abstract class QueryFilter
{
    protected array $sortable = [];

    public function apply(Builder $query, Request $request): Builder
    {
        $this->filter($query, $request);

        return $this->sort($query, $request);
    }

    protected function filter(Builder $query, Request $request): void
    {
        // Filters will be added in the child filter class.
    }

    protected function sort(Builder $query, Request $request): Builder
    {
        $sorts = explode(',', $request->query('sort', ''));

        foreach ($sorts as $sort) {
            if ($sort === '') {
                continue;
            }

            $direction = str_starts_with($sort, '-') ? 'desc' : 'asc';
            $field = ltrim($sort, '-');

            if (array_key_exists($field, $this->sortable)) {
                $query->orderBy($this->sortable[$field], $direction);
            }
        }

        return $query;
    }
}
