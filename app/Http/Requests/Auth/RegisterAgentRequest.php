<?php

namespace App\Http\Requests\Auth;

use App\Models\TravelAgency;

class RegisterAgentRequest extends RegisterCustomerRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        // Keep the customer account rules and add rules for agency details.
        return [
            ...parent::rules(), //include the rules from the parent class (RegisterCustomerRequest) for customer account validation
            'agency_name' => ['required', 'string', 'max:255', 'unique:'.TravelAgency::class.',name'],
            'agency_email' => ['required', 'string', 'email', 'max:255'],
            'agency_phone' => ['nullable', 'digits:10'],
            'agency_city' => ['nullable', 'string', 'max:100'],
            'agency_country' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            ...parent::messages(),
            'agency_name.unique' => 'An agency with this name is already registered.',
            'agency_phone.digits' => 'Enter exactly 10 digits, without spaces or symbols.',
        ];
    }

    protected function prepareForValidation(): void
    {
        // Clean the account fields using the shared registration rules.
        parent::prepareForValidation();

        // Clean the agency contact details before validation.
        $this->merge([
            'agency_email' => is_string($this->input('agency_email')) ? mb_strtolower(trim($this->input('agency_email'))) : $this->input('agency_email'),
            'agency_phone' => $this->filled('agency_phone') ? trim((string) $this->input('agency_phone')) : null,
        ]);
    }
}
