<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOutgoing extends Model
{
    protected $fillable = [
        'material_id',
        'barcode',
        'quantity',
        'destination',
        'release_date'
    ];

    public function material(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Material::class);
    }
}
