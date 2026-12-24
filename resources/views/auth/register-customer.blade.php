<x-layouts.guest title="Create your account">
    <h1 class="text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">Create your traveller account</h1>
    <p class="mt-2 text-sm text-slate-600">Browse packages, pick a departure and book your trip.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-8" novalidate>
        @csrf

        <x-form.error-summary />

        <div class="space-y-5">
            <x-form.field name="name" label="Full name" autocomplete="name" autofocus />
            <x-form.field name="email" label="Email" type="email" autocomplete="email" />
            <x-form.field name="phone" label="Phone" type="tel" autocomplete="tel" optional hint="Agencies use this to contact you about your booking." />
            <x-form.field name="password" label="Password" type="password" autocomplete="new-password" hint="At least 8 characters, with upper and lower case letters and a number." />
            <x-form.field name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" />
        </div>

        <x-button class="mt-7" loading-text="Creating account…">Create account</x-button>
    </form>

    <div class="mt-8 border-t border-slate-200 pt-6 text-sm text-slate-600">
        <p>
            Already registered?
            <a href="{{ route('login') }}" class="font-medium text-brand-700 underline-offset-4 hover:underline">Log in</a>
        </p>
        <p class="mt-1.5">
            Run a travel agency?
            <a href="{{ route('register.agent') }}" class="font-medium text-brand-700 underline-offset-4 hover:underline">Register as an agent</a>
        </p>
    </div>
</x-layouts.guest>
