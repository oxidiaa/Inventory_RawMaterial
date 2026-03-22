<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = [
        'item_code',
        'item_name',
        'unit',
        'min_stock'
    ];

    public function incomes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StockIncome::class);
    }

    public function outgoings(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(StockOutgoing::class);
    }

    public function inventory(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Inventory::class);
    }
}
