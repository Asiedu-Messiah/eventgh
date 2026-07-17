<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payout extends Model
{
    protected $fillable = [
        'organizer_id', 'event_id', 'gross_sales', 'commission_amount',
        'net_payout', 'status', 'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'gross_sales' => 'decimal:2',
            'commission_amount' => 'decimal:2',
            'net_payout' => 'decimal:2',
            'paid_at' => 'datetime',
        ];
    }

    public function organizer()
    {
        return $this->belongsTo(Organizer::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
