<?php

namespace App\Http\Filters\V1;

/**
 * Filters and sort columns allowed on the user endpoints.
 */
class UserFilter extends QueryFilter
{
    protected array $sortable = [
        'name',
        'email',
        'role',
        'createdAt' => 'created_at',
        'updatedAt' => 'updated_at',
    ];

    /**
     * ?id=1,2
     */
    public function id($value): void
    {
        $this->builder->whereIn('id', explode(',', $value));
    }

    /**
     * ?name=*john*
     */
    public function name($value): void
    {
        $this->builder->where('name', 'like', $this->wildcard($value));
    }

    /**
     * ?email=*example.com
     */
    public function email($value): void
    {
        $this->builder->where('email', 'like', $this->wildcard($value));
    }

    /**
     * ?role=admin,client
     */
    public function role($value): void
    {
        $this->builder->whereIn('role', explode(',', $value));
    }

    /**
     * ?createdAt=2026-08-19 or ?createdAt=2026-08-01,2026-08-31
     */
    public function createdAt($value): void
    {
        $this->dateFilter('created_at', $value);
    }

    /**
     * ?updatedAt=2026-08-19 or ?updatedAt=2026-08-01,2026-08-31
     */
    public function updatedAt($value): void
    {
        $this->dateFilter('updated_at', $value);
    }

    /**
     * ?include=customer,business-transactions
     */
    public function include($value): void
    {
        $relationships = [
            'customer' => 'customer',
            'created-ledger-entries' => 'createdLedgerEntries',
            'business-transactions' => 'businessTransactions',
        ];

        $requested = array_map('trim', explode(',', $value));
        $allowed = array_intersect_key($relationships, array_flip($requested));

        $this->builder->with(array_values($allowed));
    }

    private function wildcard(string $value): string
    {
        return str_replace('*', '%', $value);
    }

    private function dateFilter(string $column, string $value): void
    {
        $dates = explode(',', $value);

        if (count($dates) > 1) {
            $this->builder->whereBetween($column, $dates);

            return;
        }

        $this->builder->whereDate($column, $value);
    }
}
