<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        // Only this customer's own bookings, ordered by departure date.
        $bookings = $request->user()->bookings()
            ->with(['departure:id,package_id,departs_on,returns_on', 'departure.package:id,title,destination_id,image_path', 'departure.package.destination:id,name,country,latitude,longitude'])
            ->join('departures', 'departures.id', '=', 'bookings.departure_id')
            ->orderBy('departures.departs_on')
            ->select('bookings.*')
            ->get();

        [$upcoming, $past] = $bookings->partition(fn ($b) => $b->departure->returns_on->gte(today()));
        $past = $past->reverse()->values(); // most recent trip first

        return view('customer.dashboard', compact('upcoming', 'past'));
    }
}
