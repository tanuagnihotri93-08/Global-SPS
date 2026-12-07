<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ContactSubmitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation se pehle input clean karo.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => $this->clean($this->input('name')),
            'company' => $this->clean($this->input('company')),
            'email' => is_string($this->input('email'))
                ? mb_strtolower(trim($this->input('email')))
                : null,
            // phone: spaces, dashes, +91 / 0 prefix hata do
            'phone' => $this->normalizePhone($this->input('phone')),
            'message' => $this->clean($this->input('message'), true),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'regex:/^[\p{L}\p{M}][\p{L}\p{M}\s.\'\-]*$/u',
            ],
            'company' => [
                'required',
                'string',
                'min:2',
                'max:150',
                'regex:/^[\p{L}\p{N}\p{M}\s.,&\'()\-\/]+$/u',
            ],
            'phone' => [
                'nullable',
                'string',
                'regex:/^[6-9][0-9]{9}$/',  // Indian mobile: 10 digits, 6-9 se start
            ],
            'email' => [
                'required',
                'string',
                'max:255',
                'email:rfc',
            ],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
            // Honeypot: real users ise khali chhodenge
            'website' => ['present', 'max:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Please enter your name.',
            'name.min' => 'Name must be at least 2 characters.',
            'name.regex' => 'Name can only contain letters, spaces, dots, apostrophes and hyphens.',
            'company.required' => 'Please enter your company name.',
            'company.min' => 'Company name must be at least 2 characters.',
            'company.regex' => 'Company name contains invalid characters.',
            'phone.regex' => 'Please enter a valid 10-digit Indian mobile number.',
            'email.required' => 'Please enter your work email address.',
            'email.email' => 'Please enter a valid email address.',
            'message.required' => 'Please tell us how we can help.',
            'message.min' => 'Message must be at least 10 characters.',
            'website.max' => 'Invalid submission.',
            'website.present' => 'Invalid submission.',
            '*.max' => 'This field is too long. Please shorten it and try again.',
        ];
    }

    /**
     * Tags, control characters aur extra whitespace hatao.
     */
    private function clean(mixed $value, bool $multiline = false): ?string
    {
        if (!is_string($value)) {
            return null;
        }

        $value = strip_tags($value);
        // null bytes + control characters (newline/tab chhodke)
        $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';

        if ($multiline) {
            $value = preg_replace("/\r\n|\r/", "\n", $value) ?? $value;
            $value = preg_replace("/\n{3,}/", "\n\n", $value) ?? $value;  // 3+ blank lines -> 2
            $value = preg_replace('/[ \t]+/', ' ', $value) ?? $value;
        } else {
            $value = preg_replace('/\s+/u', ' ', $value) ?? $value;
        }

        return trim($value);
    }

    private function normalizePhone(mixed $value): ?string
    {
        if (!is_string($value) || trim($value) === '') {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $value) ?? '';

        // +91XXXXXXXXXX ya 91XXXXXXXXXX -> last 10 digits
        if (strlen($digits) === 12 && str_starts_with($digits, '91')) {
            $digits = substr($digits, 2);
        }
        // 0XXXXXXXXXX -> 10 digits
        if (strlen($digits) === 11 && str_starts_with($digits, '0')) {
            $digits = substr($digits, 1);
        }

        return $digits;
    }
}