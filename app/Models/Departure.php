<?php

namespace App\Models;

use Database\Factories\DepartureFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['departs_on', 'returns_on', 'capacity'])]
class Departure extends Model
{
    /** @use HasFactory<DepartureFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'departs_on' => 'date',
            'returns_on' => 'date',
        ];
    }

    /** Seats still open for booking. */
    protected function seatsAvailable(): Attribute
    {
        return Attribute::get(fn () => max(0, $this->capacity - $this->seats_taken));
    }

    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereDate('departs_on', '>=', today());
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }
}
