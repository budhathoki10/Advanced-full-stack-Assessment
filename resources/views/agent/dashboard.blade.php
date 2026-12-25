<x-layouts.app title="Agent dashboard">
    <p class="text-sm font-medium text-brand-700">Agent workspace</p>
    <h1 class="mt-1 text-2xl font-semibold tracking-tight sm:text-3xl">{{ $agency->name }}</h1>
    <p class="mt-2 text-sm text-slate-600">Signed in as {{ auth()->user()->name }}.</p>

    <section class="mt-10 rounded-xl border border-slate-200 bg-white p-6" aria-labelledby="agency-heading">
        <h2 id="agency-heading" class="text-base font-semibold">Agency profile</h2>
        <dl class="mt-5 grid gap-x-8 gap-y-5 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-slate-500">Contact email</dt>
                <dd class="mt-0.5 break-words font-medium">{{ $agency->email }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Phone</dt>
                <dd class="mt-0.5 font-medium">{{ $agency->phone ?: 'Not provided' }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Location</dt>
                <dd class="mt-0.5 font-medium">{{ collect([$agency->city, $agency->country])->filter()->implode(', ') ?: 'Not provided' }}</dd>
            </div>
            <div>
                <dt class="text-slate-500">Agency handle</dt>
                <dd class="mt-0.5 break-all font-medium">{{ $agency->slug }}</dd>
            </div>
        </dl>
    </section>

    <p class="mt-6 text-sm text-slate-600">Destinations, packages and bookings will appear here as those features are added.</p>
</x-layouts.app>
