<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCampaignRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'campaign_name' => ['required', 'string', 'max:255'],
            'campaign_location' => ['nullable', 'string', 'max:255'],
            'drive_date' => ['nullable', 'date'],
            'status' => ['required', 'string', 'in:Planned,Active,Completed,Cancelled'],
            'blood_units_needed' => ['nullable', 'integer', 'min:1'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'campaign_name.required' => 'Please enter a campaign name.',
            'campaign_name.max' => 'The campaign name may not exceed 255 characters.',
            'campaign_location.max' => 'The campaign location may not exceed 255 characters.',
            'drive_date.date' => 'Please enter a valid campaign date.',
            'status.in' => 'Please select a valid campaign status.',
            'blood_units_needed.integer' => 'Blood units needed must be a whole number.',
            'blood_units_needed.min' => 'Blood units needed must be at least 1.',
            'notes.max' => 'Notes may not exceed 2000 characters.',
        ];
    }
}
