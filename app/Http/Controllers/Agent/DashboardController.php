<?php

namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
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

        return view('agent.dashboard', ['agency' => $agency]);
    }
}
