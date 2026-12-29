<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// `role` is intentionally not mass assignable: set it explicitly at registration.
#[Fillable(['name', 'email', 'phone', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    // returns true if this user is an agent, false if they are a customer.
    public function isAgent(): bool
    {
        return $this->role === UserRole::Agent;
    }

    public function isCustomer(): bool
    {
        return $this->role === UserRole::Customer;
    }

    /** Where this user lands after signing in. */
    // if the user is agent go to agent dashboard else go to customer dashboard
    public function dashboardUrl(): string
    {
        return $this->isAgent() ? route('agent.dashboard') : route('customer.dashboard');
    }

    /** True when this user is an agent who owns the agency with the given id. */
    //This method checks whether the current user is an agent who owns a specific agency
    public function ownsAgency(?int $agencyId): bool
    {
        return $agencyId !== null && $this->isAgent() && $this->agency?->id === $agencyId;
    }

    /** The agency this agent owns. */
    public function agency(): HasOne
    {
        return $this->hasOne(TravelAgency::class);
    }

    /** Bookings made by this customer. */
    // user to booking relationship
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class, 'customer_id');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class, 'customer_id');
    }
}
