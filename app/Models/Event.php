<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'organizer_id', 'event_category_id', 'venue_id', 'title', 'slug',
        'description', 'banner_image_path', 'event_date', 'start_time',
        'end_time', 'status', 'is_featured', 'published_at',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'is_featured' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function organizer()
    {
        return $this->belongsTo(Organizer::class);
    }

    public function category()
    {
        return $this->belongsTo(EventCategory::class, 'event_category_id');
    }

    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    public function ticketTypes()
    {
        return $this->hasMany(TicketType::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function checkins()
    {
        return $this->hasMany(Checkin::class);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeUpcoming($query)
    {
        return $query->where('event_date', '>=', now()->toDateString())
            ->orderBy('event_date');
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getStartingPriceAttribute(): ?float
    {
        return $this->ticketTypes()->min('price');
    }

    public function getFormattedStartingPriceAttribute(): string
    {
        $price = $this->starting_price;

        return $price === null ? 'Free' : 'GH₵ ' . number_format($price, 2);
    }

    public function getTotalTicketsSoldAttribute(): int
    {
        return $this->ticketTypes()->sum('quantity_sold');
    }

    public function isPast(): bool
    {
        return $this->event_date->isPast();
    }
}
