<?php

namespace App\Http\Controllers\Customer;

use App\Enums\PackageStatus;
use App\Enums\BookingStatus;
use App\Http\Controllers\Controller;
use App\Models\Departure;
use App\Models\Booking;
use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    public function store(Request $request, Package $package): RedirectResponse
    {
        Gate::authorize('create', \App\Models\Booking::class);
        abort_unless($package->status === PackageStatus::Published, 404);

        $data = $request->validate([
            'departure_id' => ['required', 'integer'],
            'travellers' => ['required', 'integer', 'between:1,65535'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $package, $data) {
            $departure = Departure::whereKey($data['departure_id'])->lockForUpdate()->first();

            if (! $departure || $departure->package_id !== $package->id || $departure->departs_on->isBefore(today())) {
                throw ValidationException::withMessages(['departure_id' => 'Choose an upcoming departure for this package.']);
            }

            if ($data['travellers'] > $departure->seats_available) {
                throw ValidationException::withMessages(['travellers' => 'This departure does not have enough open seats.']);
            }

            $booking = $request->user()->bookings()->make([
                'travellers' => $data['travellers'],
                'notes' => $data['notes'] ?? null,
            ]);
            $booking->departure_id = $departure->id;
            $booking->unit_price = $package->base_price;
            $booking->total_price = bcmul((string) $package->base_price, (string) $data['travellers'], 2);
            $booking->save();
        });

        return redirect()->route('customer.dashboard')->with('success', 'Booking request sent to the agency.');
    }

    public function cancel(Booking $booking): RedirectResponse
    {
        Gate::authorize('cancel', $booking);

        DB::transaction(function () use ($booking) {
            $departure = Departure::whereKey($booking->departure_id)->lockForUpdate()->firstOrFail();
            $booking->refresh();

            if (! in_array($booking->status, [BookingStatus::Pending, BookingStatus::Confirmed], true)) {
                throw ValidationException::withMessages(['booking' => 'This booking can no longer be cancelled.']);
            }

            if ($booking->status === BookingStatus::Confirmed) {
                $departure->decrement('seats_taken', $booking->travellers);
            }

            $booking->status = BookingStatus::Cancelled;
            $booking->cancelled_at = now();
            $booking->save();
        });

        return back()->with('success', 'Booking cancelled.');
    }
}
