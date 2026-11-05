<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'transaction_type'])]
class Category extends Model
{
    use HasFactory;

    public function businessTransactions(): HasMany
    {
        return $this->hasMany(BusinessTransaction::class);
    }
}
