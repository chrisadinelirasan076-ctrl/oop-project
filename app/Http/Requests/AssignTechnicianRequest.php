<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;

class AssignTechnicianRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->canManageFacilities();
    }

    public function rules(): array
    {
        return [
            'assigned_to' => [
                'required',
                'exists:users,id',
                function ($attribute, $value, $fail) {
                    $user = User::find($value);
                    if (!$user || $user->role !== User::ROLE_MAINTENANCE || !$user->is_active) {
                        $fail('The selected user must be an active maintenance technician.');
                    }
                },
            ],
            'priority' => ['required', 'in:low,medium,high,critical'],
            'expected_completion_date' => ['required', 'date', 'after_or_equal:today'],
            'instructions' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'assigned_to.required' => 'Please select a maintenance technician.',
            'expected_completion_date.required' => 'Please set an expected completion date.',
            'expected_completion_date.after_or_equal' => 'Expected completion date cannot be in the past.',
        ];
    }
}
