<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDonationLogRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'donor_id' => ['required', 'integer', 'exists:donors,id'],
            'donation_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:0', 'max:99999999.99'],
            'status' => ['required', 'string', 'in:Pending,Completed,Cancelled'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'donor_id.required' => 'Please select a donor.',
            'donor_id.exists' => 'The selected donor does not exist.',
            'donation_date.required' => 'Please enter the donation date.',
            'donation_date.date' => 'Please enter a valid donation date.',
            'amount.required' => 'Please enter the blood volume.',
            'amount.numeric' => 'The blood volume must be a number.',
            'amount.min' => 'The blood volume cannot be negative.',
            'amount.max' => 'The blood volume must be between 0 and 99999999.99 mL.',
            'status.in' => 'Please select a valid donation status.',
            'notes.max' => 'Notes may not exceed 2000 characters.',
        ];
    }
}
