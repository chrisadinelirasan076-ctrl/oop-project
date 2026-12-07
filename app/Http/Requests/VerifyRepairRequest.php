<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VerifyRepairRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->canManageFacilities();
    }

    public function rules(): array
    {
        return [
            'decision' => ['required', 'in:verify,request_revision'],
            'verification_notes' => ['nullable', 'string', 'max:1000'],
            'facility_condition' => ['required_if:decision,verify', 'in:good,fair,damaged,under_maintenance,decommissioned'],
        ];
    }

    public function messages(): array
    {
        return [
            'decision.required' => 'Please select whether to verify or request revision.',
            'facility_condition.required_if' => 'Please record the new facility condition upon verification.',
        ];
    }
}
