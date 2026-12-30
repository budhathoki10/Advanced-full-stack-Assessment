<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Public catalogue home: published packages with a simple keyword search.
 * Destination, price and duration filters arrive with the full catalogue (roadmap day 7).
 */
class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $search = trim((string) $request->string('q'));

        $destinations = Destination::published()
            ->with([
                'agency:id,name',
                'departures' => fn ($q) => $q->upcoming()->orderBy('departs_on'),
            ])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->when($search !== '', function (Builder $query) use ($search) {
                $like = '%'.addcslashes($search, '%_\\').'%';
                $query->where(fn (Builder $q) => $q
                    ->where('title', 'like', $like)
                    ->orWhere('name', 'like', $like)
                    ->orWhere('country', 'like', $like));
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('home', ['destinations' => $destinations, 'search' => $search]);
    }
}
