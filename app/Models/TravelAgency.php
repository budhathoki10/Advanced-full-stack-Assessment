<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Database\Factories\TravelAgencyFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'slug', 'description', 'email', 'phone', 'address', 'city', 'country', 'logo_path'])]
class TravelAgency extends Model
{
    /** @use HasFactory<TravelAgencyFactory> */
    use HasFactory, HasUniqueSlug;

    protected function slugSource(): string
    {
        return 'name';
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function destinations(): HasMany
    {
        return $this->hasMany(Destination::class);
    }

    public function packages(): HasMany
    {
        return $this->hasMany(Package::class);
    }
}
