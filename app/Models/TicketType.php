<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TicketType extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id', 'name', 'description', 'price',
        'quantity_available', 'quantity_sold',
        'sales_start_at', 'sales_end_at',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'sales_start_at' => 'datetime',
            'sales_end_at' => 'datetime',
        ];
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getRemainingQuantityAttribute(): int
    {
        return max(0, $this->quantity_available - $this->quantity_sold);
    }

    public function getFormattedPriceAttribute(): string
    {
        return $this->price == 0 ? 'Free' : 'GH₵ ' . number_format($this->price, 2);
    }

    public function isOnSale(): bool
    {
        $now = now();

        if ($this->remaining_quantity <= 0) {
            return false;
        }

        if ($this->sales_start_at && $now->lt($this->sales_start_at)) {
            return false;
        }

        if ($this->sales_end_at && $now->gt($this->sales_end_at)) {
            return false;
        }

        return true;
    }
}
