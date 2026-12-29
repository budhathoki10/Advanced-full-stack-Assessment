<?php

namespace App\Http\Controllers\Agent;

use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Departure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Booking::class);

        $bookings = Booking::forAgency($request->user()->agency)
            ->with(['customer:id,name,email', 'departure.package:id,title'])
            ->latest()->paginate(15);

        return view('agent.bookings.index', compact('bookings'));
    }

    public function confirm(Booking $booking): RedirectResponse
    {
        Gate::authorize('manage', $booking);

        DB::transaction(function () use ($booking) {
            $departure = Departure::whereKey($booking->departure_id)->lockForUpdate()->firstOrFail();
            $booking->refresh();

            if ($booking->status !== BookingStatus::Pending) {
                throw ValidationException::withMessages(['booking' => 'Only pending requests can be confirmed.']);
            }

            if ($departure->departs_on->isBefore(today()) || $booking->travellers > $departure->seats_available) {
                throw ValidationException::withMessages(['booking' => 'This departure no longer has enough open seats.']);
            }

            $departure->increment('seats_taken', $booking->travellers);
            $booking->status = BookingStatus::Confirmed;
            $booking->confirmed_at = now();
            $booking->save();
        });

        return back()->with('success', 'Booking confirmed.');
    }

    public function reject(Booking $booking): RedirectResponse
    {
        Gate::authorize('manage', $booking);

        DB::transaction(function () use ($booking) {
            Departure::whereKey($booking->departure_id)->lockForUpdate()->firstOrFail();
            $booking->refresh();

            if ($booking->status !== BookingStatus::Pending) {
                throw ValidationException::withMessages(['booking' => 'Only pending requests can be rejected.']);
            }

            $booking->status = BookingStatus::Rejected;
            $booking->save();
        });

        return back()->with('success', 'Booking rejected.');
    }
}
