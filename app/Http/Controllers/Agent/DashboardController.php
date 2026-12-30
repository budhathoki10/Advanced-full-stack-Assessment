<?php

namespace App\Http\Controllers\Agent;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Departure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $agency = $request->user()->agency;

        // An agent without an agency (data created outside registration) has nothing to manage.
        abort_if($agency === null, 403, 'No agency is linked to this account.');
        Gate::authorize('view', $agency);

        // Every query below is scoped to this agency only.
        $bookings = Booking::forAgency($agency);

        $stats = [
            'pending' => (clone $bookings)->where('status', BookingStatus::Pending)->count(),
            'confirmed' => (clone $bookings)->where('status', BookingStatus::Confirmed)->count(),
            'collected' => (float) (clone $bookings)->sum('amount_paid'),
            'published' => $agency->destinations()->published()->count(),
            'destinations' => $agency->destinations()->count(),
        ];

        $pendingBookings = (clone $bookings)
            ->where('status', BookingStatus::Pending)
            ->with(['customer:id,name,email', 'departure:id,destination_id,departs_on,returns_on', 'departure.destination:id,title'])
            ->oldest()
            ->limit(5)
            ->get();

        $upcomingDepartures = Departure::query()
            ->whereHas('destination', fn ($q) => $q->where('travel_agency_id', $agency->id))
            ->upcoming()
            ->with('destination:id,title')
            ->orderBy('departs_on')
            ->limit(5)
            ->get();

        return view('agent.dashboard', compact('agency', 'stats', 'pendingBookings', 'upcomingDepartures'));
    }
}
