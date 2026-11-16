<?php

namespace App\Http\Filters\V1;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

abstract class QueryFilter
{
    protected array $sortable = [];

    protected Builder $builder;

    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function apply(Builder $builder): Builder
    {
        $this->builder = $builder;

        foreach ($this->request->all() as $key => $value) {
            if ($key !== 'apply' && ! str_starts_with($key, '_') && method_exists($this, $key)) {
                $this->{$key}($value);
            }
        }

        return $builder;
    }

    /**
     * ?sort=name or ?sort=-createdAt,email
     */
    protected function sort($value): void
    {
        foreach (explode(',', $value) as $sortAttribute) {
            $direction = 'asc';

            if (str_starts_with($sortAttribute, '-')) {
                $direction = 'desc';
                $sortAttribute = substr($sortAttribute, 1);
            }

            if (
                ! array_key_exists($sortAttribute, $this->sortable)
                && ! in_array($sortAttribute, $this->sortable, true)
            ) {
                continue;
            }

            $columnName = $this->sortable[$sortAttribute] ?? $sortAttribute;
            $this->builder->orderBy($columnName, $direction);
        }
    }
}
