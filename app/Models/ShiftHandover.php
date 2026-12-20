<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

use App\Models\User;
class ShiftHandover extends Model
{
    protected $fillable = [
        'tanggal',
        'shift',
        'barista_id',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
        ];
    }

    public function barista(): BelongsTo
    {
        return $this->belongsTo(User::class, 'barista_id');
    }

    public function stockItems(): HasMany
    {
        return $this->hasMany(ShiftStockItem::class, 'shift_handover_id');
    }
}