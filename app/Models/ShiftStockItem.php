<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use App\Models\ShiftHandover;
class ShiftStockItem extends Model
{
    protected $fillable = [
        'shift_handover_id',
        'item_name',
        'unit',
        'opening_stock',
        'closing_stock',
        'minimum_stock',
    ];

    protected function casts(): array
    {
        return [
            'opening_stock' => 'decimal:2',
            'closing_stock' => 'decimal:2',
            'minimum_stock' => 'decimal:2',
        ];
    }

    public function shiftHandover(): BelongsTo
    {
        return $this->belongsTo(ShiftHandover::class, 'shift_handover_id');
    }
}