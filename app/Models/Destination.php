<?php

namespace App\Models;

use App\Enums\DestinationStatus;
use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\DestinationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'country', 'title', 'slug', 'summary', 'description', 'latitude', 'longitude', 'image_path', 'base_price', 'duration_days', 'status'])]
class Destination extends Model
{
    /** @use HasFactory<DestinationFactory> */
    use HasFactory, HasUniqueSlug;

    protected function slugSource(): string
    {
        return 'title';
    }

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'base_price' => 'decimal:2',
            'status' => DestinationStatus::class,
        ];
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(TravelAgency::class, 'travel_agency_id');
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', DestinationStatus::Published);
    }

    public function itineraries(): HasMany
    {
        return $this->hasMany(Itinerary::class)->orderBy('day_number');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function departures(): HasMany
    {
        return $this->hasMany(Departure::class)->orderBy('departs_on');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
