<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePhlebotomistRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'license_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('phlebotomists', 'license_number')
                    ->ignore($this->route('phlebotomist'))
                    ->where(fn ($query) => $query->whereRaw('LOWER(license_number) = ?', [strtolower($this->input('license_number'))])),
            ],
            'phone' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:255'],
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => is_string($this->name) ? trim($this->name) : $this->name,
            'license_number' => is_string($this->license_number) ? strtoupper(trim($this->license_number)) : $this->license_number,
            'phone' => is_string($this->phone) ? trim($this->phone) : $this->phone,
            'email' => is_string($this->email) ? strtolower(trim($this->email)) : $this->email,
        ]);
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter the phlebotomist name.',
            'license_number.required' => 'Please enter the license number.',
            'license_number.unique' => 'This license number is already registered.',
            'email.email' => 'Please enter a valid email address.',
        ];
    }
}
