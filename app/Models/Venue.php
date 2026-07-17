<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venue extends Model
{
    protected $fillable = ['name', 'address', 'region', 'city', 'capacity'];

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function getFullLocationAttribute(): string
    {
        return "{$this->name}, {$this->city}, {$this->region}";
    }
}
