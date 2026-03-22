<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockIncome extends Model
{
    protected $fillable = [
        'material_id',
        'barcode',
        'quantity',
        'batch_number',
        'arrival_date'
    ];

    public function material(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Material::class);
    }
}
