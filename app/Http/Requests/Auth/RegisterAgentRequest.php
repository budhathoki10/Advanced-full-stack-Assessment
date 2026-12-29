<?php

namespace App\Http\Requests\Auth;

use App\Models\TravelAgency;

class RegisterAgentRequest extends RegisterCustomerRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'agency_name' => ['required', 'string', 'max:255', 'unique:'.TravelAgency::class.',name'],
            'agency_email' => ['required', 'string', 'email', 'max:255'],
            'agency_phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9+()\-\s.]{6,}$/'],
            'agency_city' => ['nullable', 'string', 'max:100'],
            'agency_country' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            ...parent::messages(),
            'agency_name.unique' => 'An agency with this name is already registered.',
            'agency_phone.regex' => 'Enter a valid phone number, for example +977 01-4412345.',
        ];
    }

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        $this->merge([
            'agency_email' => is_string($this->input('agency_email')) ? mb_strtolower(trim($this->input('agency_email'))) : $this->input('agency_email'),
            'agency_phone' => $this->filled('agency_phone') ? trim((string) $this->input('agency_phone')) : null,
        ]);
    }
}
