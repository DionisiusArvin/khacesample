<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Table extends Model
{
    protected $fillable = [
        'table_number',
        'capacity',
        'x_pos',
        'y_pos',
        'zone',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'x_pos' => 'float',
            'y_pos' => 'float',
        ];
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    /**
     * Scope: only active tables
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
