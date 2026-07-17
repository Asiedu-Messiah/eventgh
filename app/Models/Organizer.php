<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Organizer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'organization_name', 'logo_path', 'bio',
        'phone', 'momo_number', 'verified_status', 'verified_at',
    ];

    protected function casts(): array
    {
        return ['verified_at' => 'datetime'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function payouts()
    {
        return $this->hasMany(Payout::class);
    }

    public function isVerified(): bool
    {
        return $this->verified_status === 'verified';
    }

    public function scopeVerified($query)
    {
        return $query->where('verified_status', 'verified');
    }
}
