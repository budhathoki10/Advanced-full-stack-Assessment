<x-layouts.guest title="Register your agency">
    <h1 class="text-2xl font-semibold tracking-tight text-ink sm:text-[28px] sm:leading-[34px]">Register your agency</h1>
    <p class="mt-2 text-sm text-ink-2">Set up your agent account and agency profile together. You can edit the agency details later.</p>

    <form method="POST" action="{{ route('register.agent') }}" class="mt-8" novalidate>
        @csrf

        <x-form.error-summary />

        <fieldset>
            <legend class="text-eyebrow font-semibold uppercase text-ink-3">Your account</legend>
            <div class="mt-4 space-y-5">
                <x-form.field name="name" label="Full name" autocomplete="name" autofocus />
                <x-form.field name="email" label="Login email" type="email" autocomplete="email" />
                <x-form.field name="phone" label="Phone" type="tel" autocomplete="tel" optional hint="10 digits, without spaces or country code." />
                <x-form.field name="password" label="Password" type="password" autocomplete="new-password" hint="At least 8 characters, with upper and lower case letters and a number." />
                <x-form.field name="password_confirmation" label="Confirm password" type="password" autocomplete="new-password" />
            </div>
        </fieldset>

        <div class="mt-9 border-t border-line pt-8">
            <fieldset>
                <legend class="text-eyebrow font-semibold uppercase text-ink-3">Your agency</legend>
                <div class="mt-4 space-y-5">
                    <x-form.field name="agency_name" label="Agency name" autocomplete="organization" />
                    <x-form.field name="agency_email" label="Agency contact email" type="email" hint="Shown to travellers on your packages." />
                    <x-form.field name="agency_phone" label="Agency phone" type="tel" optional hint="10 digits, without spaces or country code." />
                    <div class="grid gap-5 sm:grid-cols-2">
                        <x-form.field name="agency_city" label="City" optional />
                        <x-form.field name="agency_country" label="Country" optional />
                    </div>
                </div>
            </fieldset>
        </div>

        <x-button block class="mt-8" loading-text="Creating agency…">Create agent account</x-button>
    </form>

    <div class="mt-8 border-t border-line pt-6 text-sm text-ink-2">
        <p>
            Already registered?
            <a href="{{ route('login') }}" class="font-medium text-brand-700 underline-offset-4 hover:underline">Log in</a>
        </p>
        <p class="mt-1.5">
            Looking to book a trip?
            <a href="{{ route('register') }}" class="font-medium text-brand-700 underline-offset-4 hover:underline">Create a traveller account</a>
        </p>
    </div>
</x-layouts.guest>
