<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Reservation extends Model
{
    protected $fillable = [
        'booking_code',
        'user_id',
        'table_id',
        'guest_name',
        'guest_phone',
        'guest_email',
        'date',
        'start_time',
        'end_time',
        'guest_count',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'guest_count' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function table(): BelongsTo
    {
        return $this->belongsTo(Table::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function menuItems(): BelongsToMany
    {
        return $this->belongsToMany(MenuItem::class, 'reservation_menu_item')
            ->withPivot('quantity', 'price_at_order')
            ->withTimestamps();
    }

    /**
     * Scope: active reservations (not cancelled)
     */
    public function scopeActive($query)
    {
        return $query->whereNotIn('status', ['cancelled']);
    }
}
