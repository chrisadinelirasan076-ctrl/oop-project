<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DamageReportStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->is_active;
    }

    public function rules(): array
    {
        return [
            'classroom_id' => ['required', 'exists:classrooms,id'],
            'facility_id' => ['nullable', 'exists:facilities,id'],
            'facility_category_id' => ['required', 'exists:facility_categories,id'],
            'damage_type' => ['required', 'string', 'max:100'],
            'location_details' => ['nullable', 'string', 'max:150'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'], // Max 5MB
            'is_safety_hazard' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'classroom_id.required' => 'Please select the classroom where the damage is located.',
            'facility_category_id.required' => 'Please specify the facility category.',
            'damage_type.required' => 'Please provide the damage type (e.g., Broken Leg, Water Leak, Not Powering On).',
            'description.min' => 'Please provide at least 10 characters describing the issue.',
            'photo.image' => 'The uploaded file must be an image.',
            'photo.max' => 'Damage photos cannot exceed 5 megabytes.',
        ];
    }
}
