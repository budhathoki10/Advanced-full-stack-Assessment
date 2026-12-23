<?php

namespace App\Models;

use App\Enums\PackageStatus;
use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\PackageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['destination_id', 'title', 'slug', 'summary', 'description', 'base_price', 'duration_days', 'image_path', 'status'])]
class Package extends Model
{
    /** @use HasFactory<PackageFactory> */
    use HasFactory, HasUniqueSlug;

    protected function slugSource(): string
    {
        return 'title';
    }

    protected function casts(): array
    {
        return [
            'base_price' => 'decimal:2',
            'status' => PackageStatus::class,
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', PackageStatus::Published);
    }

    public function agency(): BelongsTo
    {
        return $this->belongsTo(TravelAgency::class, 'travel_agency_id');
    }

    public function destination(): BelongsTo
    {
        return $this->belongsTo(Destination::class);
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
