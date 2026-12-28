<?php

namespace App\Http\Controllers;

use App\Models\Package;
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

        $packages = Package::published()
            ->with([
                'destination:id,name,country,latitude,longitude',
                'agency:id,name',
                'departures' => fn ($q) => $q->upcoming()->orderBy('departs_on'),
            ])
            ->withAvg('reviews', 'rating')
            ->withCount('reviews')
            ->when($search !== '', function (Builder $query) use ($search) {
                $like = '%'.addcslashes($search, '%_\\').'%';
                $query->where(fn (Builder $q) => $q
                    ->where('title', 'like', $like)
                    ->orWhereHas('destination', fn (Builder $d) => $d->where('name', 'like', $like)->orWhere('country', 'like', $like)));
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('home', ['packages' => $packages, 'search' => $search]);
    }
}
