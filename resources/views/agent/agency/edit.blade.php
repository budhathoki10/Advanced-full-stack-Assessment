<x-layouts.agent title="Agency profile">
    <div class="max-w-2xl">
        <x-page-header eyebrow="Agency settings" title="Edit agency profile" description="Keep your agency's public contact details up to date." />

        <form method="POST" action="{{ route('agent.agency.update') }}" class="mt-8 space-y-5">
            @csrf
            @method('PUT')
            <x-form.error-summary />

            {{-- The controller passes the agency to this view. These fields show its saved details so the agent can edit them. --}}
            <x-form.field name="name" label="Agency name" :value="$agency->name" />
            <x-form.textarea name="description" label="Description" :value="$agency->description" optional />
            <x-form.field name="email" label="Contact email" type="email" :value="$agency->email" hint="Travellers can use this address to contact your agency." />
            <x-form.field name="phone" label="Agency phone" type="tel" :value="$agency->phone" optional />
            <x-form.field name="address" label="Street address" :value="$agency->address" optional />
            <div class="grid gap-5 sm:grid-cols-2">
                <x-form.field name="city" label="City" :value="$agency->city" optional />
                <x-form.field name="country" label="Country" :value="$agency->country" optional />
            </div>

            <div class="flex flex-wrap gap-3 pt-2">
                <x-button>Save changes</x-button>
                <x-button variant="secondary" :href="route('agent.dashboard')">Cancel</x-button>
            </div>
        </form>
    </div>
</x-layouts.agent>
