<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number', 'attendee_id', 'event_id', 'subtotal', 'total',
        'payment_status', 'payment_method', 'transaction_reference', 'purchased_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'total' => 'decimal:2',
            'purchased_at' => 'datetime',
        ];
    }

    public function attendee()
    {
        return $this->belongsTo(Attendee::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function tickets()
    {
        return $this->hasManyThrough(Ticket::class, OrderItem::class);
    }

    public function getFormattedTotalAttribute(): string
    {
        return 'GH₵ ' . number_format($this->total, 2);
    }

    public static function generateOrderNumber(): string
    {
        return 'EVT-' . strtoupper(uniqid());
    }
}
