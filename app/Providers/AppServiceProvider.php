<?php

namespace App\Providers;

use App\Enums\BookingStatus;
use App\Models\Booking;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // One password rule for every form: 8+ characters with mixed case and a number.
        Password::defaults(fn () => Password::min(8)->mixedCase()->numbers());

        Paginator::defaultView('pagination.tripdesk');

        // Count of booking requests waiting on the signed-in agent, shown beside "Bookings" in the sidebar.
        View::composer('components.agent.sidebar-nav', function ($view) {
            $agency = request()->user()?->agency;

            $view->with('pendingCount', $agency
                ? Booking::forAgency($agency)->where('status', BookingStatus::Pending)->count()
                : 0);
        });
    }
}
