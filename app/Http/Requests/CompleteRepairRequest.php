<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CompleteRepairRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'inspection_findings' => ['required', 'string', 'min:5', 'max:2000'],
            'repair_actions' => ['required', 'string', 'min:5', 'max:2000'],
            'labor_cost' => ['required', 'numeric', 'min:0'],
            'before_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'after_photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:5120'],
            'completion_notes' => ['nullable', 'string', 'max:1000'],
            'materials' => ['nullable', 'array'],
            'materials.*.name' => ['required_with:materials.*.quantity', 'string', 'max:150'],
            'materials.*.quantity' => ['required_with:materials.*.name', 'numeric', 'min:0.01'],
            'materials.*.unit' => ['nullable', 'string', 'max:30'],
            'materials.*.unit_cost' => ['required_with:materials.*.name', 'numeric', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'inspection_findings.required' => 'Please document your inspection findings.',
            'repair_actions.required' => 'Please document the repair actions taken.',
            'labor_cost.min' => 'Labor cost cannot be negative.',
            'materials.*.quantity.min' => 'Material quantity must be greater than zero.',
            'materials.*.unit_cost.min' => 'Unit cost cannot be negative.',
        ];
    }
}
