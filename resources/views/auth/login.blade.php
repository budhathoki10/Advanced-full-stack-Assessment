<x-layouts.guest title="Log in">
    <h1 class="text-2xl font-semibold tracking-tight text-slate-900 sm:text-3xl">Welcome back</h1>
    <p class="mt-2 text-sm text-slate-600">Log in to manage your agency or your trips.</p>

    <form method="POST" action="{{ route('login') }}" class="mt-8" novalidate>
        @csrf

        <x-form.error-summary />

        <div class="space-y-5">
            <x-form.field name="email" label="Email" type="email" autocomplete="email" autofocus />
            <x-form.field name="password" label="Password" type="password" autocomplete="current-password" />

            <label class="flex min-h-6 items-center gap-2.5 text-sm text-slate-700">
                <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="size-4 rounded border-slate-300 accent-brand-600">
                Keep me logged in on this device
            </label>
        </div>

        <x-button class="mt-7" loading-text="Logging in…">Log in</x-button>
    </form>

    <div class="mt-8 border-t border-slate-200 pt-6 text-sm text-slate-600">
        <p>New to TripDesk?</p>
        <p class="mt-1.5 space-x-1">
            <a href="{{ route('register') }}" class="font-medium text-brand-700 underline-offset-4 hover:underline">Create a traveller account</a>
            <span aria-hidden="true">·</span>
            <a href="{{ route('register.agent') }}" class="font-medium text-brand-700 underline-offset-4 hover:underline">Register your agency</a>
        </p>
    </div>
</x-layouts.guest>
