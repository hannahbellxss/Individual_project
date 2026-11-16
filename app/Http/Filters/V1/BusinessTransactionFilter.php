<?php

namespace App\Http\Filters\V1;

/**
 * Filters allowed on the business transaction endpoints.
 */
class BusinessTransactionFilter extends QueryFilter
{
    protected array $sortable = [
        'transactionType' => 'type',
        'amount',
        'transactionDate' => 'transaction_date',
        'createdAt' => 'created_at',
        'updatedAt' => 'updated_at',
    ];

    /**
     * ?createdAt=2026-08-19 or ?createdAt=2026-08-01,2026-08-31
     */
    public function createdAt($value): void
    {
        $dates = explode(',', $value);

        if (count($dates) > 1) {
            $this->builder->whereBetween('transaction_date', $dates);

            return;
        }

        $this->builder->whereDate('transaction_date', $value);
    }

    /**
     * ?updatedAt=2026-08-19 or ?updatedAt=2026-08-01,2026-08-31
     */
    public function updatedAt($value): void
    {
        $dates = explode(',', $value);

        if (count($dates) > 1) {
            $this->builder->whereBetween('updated_at', $dates);

            return;
        }

        $this->builder->whereDate('updated_at', $value);
    }

    /**
     * ?transactionType=income or ?transactionType=income,expense
     */
    public function transactionType($value): void
    {
        $this->builder->whereIn('type', explode(',', $value));
    }

    /**
     * ?category=1 or ?category=1,2
     */
    public function category($value): void
    {
        $this->builder->whereIn('category_id', explode(',', $value));
    }

    /**
     * ?user=1 or ?user=1,2
     */
    public function user($value): void
    {
        $this->builder->whereIn('user_id', explode(',', $value));
    }

    /**
     * ?amount=100 or ?amount=100,500
     */
    public function amount($value): void
    {
        $amounts = explode(',', $value);

        if (count($amounts) > 1) {
            $this->builder->whereBetween('amount', $amounts);

            return;
        }

        $this->builder->where('amount', $value);
    }

    /**
     * ?include=category,user
     */
    public function include($value): void
    {
        $allowed = array_intersect(
            array_map('trim', explode(',', $value)),
            ['category', 'user']
        );

        $this->builder->with($allowed);
    }
}
