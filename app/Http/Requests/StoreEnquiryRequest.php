<?php

namespace App\Http\Requests;

use App\Models\Service;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['phone' => preg_replace('/[\s\-()]/', '', (string) $this->input('phone'))]);
    }

    public function rules(): array
    {
        return [
            'service' => ['required', Rule::exists('services', 'slug')->where('is_active', true)],
            'location' => ['required', 'string', 'max:150'],
            'timeline' => ['required', Rule::in(array_keys(setting('leads.timelines')))],
            'budget' => ['required', Rule::in(array_keys(setting('leads.budget_ranges')))],
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'phone' => ['required', 'regex:/^(?:\+?254|0)?[17]\d{8}$/'],
            'email' => ['nullable', 'email', 'max:150'],
            'message' => ['nullable', 'string', 'max:2000'],
            'photos' => ['nullable', 'array', 'max:3'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'website' => ['prohibited'], // honeypot
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Enter a Kenyan number, e.g. 0712 345 678 or +254 712 345 678.',
            'photos.max' => 'You can add up to 3 photos.',
            'photos.*.max' => 'Each photo must be 5MB or smaller.',
            'photos.*.mimes' => 'Photos must be JPG, PNG or WebP.',
        ];
    }

    /** Phone in international format: 2547XXXXXXXX */
    public function internationalPhone(): string
    {
        return preg_replace('/^(?:\+?254|0)?/', '254', $this->input('phone'));
    }
}
