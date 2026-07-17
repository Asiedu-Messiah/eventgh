<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Ticket extends Model
{
    protected $fillable = [
        'order_item_id', 'ticket_code', 'qr_code_path', 'attendee_name',
        'attendee_email', 'status', 'checked_in_at', 'checked_in_by',
    ];

    protected function casts(): array
    {
        return ['checked_in_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::creating(function (Ticket $ticket) {
            if (empty($ticket->ticket_code)) {
                $ticket->ticket_code = strtoupper(Str::random(4)) . '-' . strtoupper(Str::random(4)) . '-' . strtoupper(Str::random(4));
            }
        });
    }

    public function orderItem()
    {
        return $this->belongsTo(OrderItem::class);
    }

    public function checkedInBy()
    {
        return $this->belongsTo(User::class, 'checked_in_by');
    }

    public function checkinLog()
    {
        return $this->hasOne(Checkin::class);
    }

    public function isCheckedIn(): bool
    {
        return $this->status === 'checked_in';
    }

    public function isValid(): bool
    {
        return $this->status === 'valid';
    }

    public function event()
    {
        return $this->orderItem->ticketType->event ?? null;
    }
}
