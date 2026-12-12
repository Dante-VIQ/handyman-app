<?php

namespace App\Http\Requests;

use App\Services\BookingService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // public booking form
    }

    public function rules(): array
    {
        return [
            // Honeypot: hidden field that only bots fill in
            'website' => 'prohibited',

            'service' => ['required', Rule::in(array_keys(config('booking.services')))],
            'appointment_date' => ['required', 'date_format:Y-m-d'],
            'appointment_time' => ['required', 'date_format:H:i'],

            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email:rfc', 'max:100'],
            'phone' => ['required', 'string', 'regex:/^\d{10,15}$/'],

            'address' => ['required', 'string', 'max:150'],
            'city' => ['required', 'string', 'max:100'],
            'zip' => [
                'required', 'regex:/^\d{5}$/',
                function ($attribute, $value, $fail) {
                    if (! app(BookingService::class)->isServiceAreaZip($value)) {
                        $fail('That ZIP code is outside our Western Washington service area. Please call us and we will see what we can do.');
                    }
                },
            ],

            'job_description' => ['required', 'string', 'min:10', 'max:2000'],
            'photos' => ['nullable', 'array', 'max:' . config('booking.limits.max_photos')],
            'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'phone.regex' => 'Enter a phone number with area code (10 digits).',
            'zip.regex' => 'Enter a 5-digit ZIP code.',
            'job_description.min' => 'Please tell us a little more about the job.',
            'photos.max' => 'You can attach up to ' . config('booking.limits.max_photos') . ' photos.',
            'photos.*.max' => 'Each photo must be 5 MB or smaller.',
            'photos.*.image' => 'Photos must be JPG, PNG or WebP images.',
        ];
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'phone' => preg_replace('/\D/', '', (string) $this->phone),
            'email' => strtolower(trim((string) $this->email)),
        ]);
    }
}
