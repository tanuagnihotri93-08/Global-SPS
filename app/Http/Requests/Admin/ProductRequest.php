<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage products') ?? false;
    }

    /** @return array<string, array<int, mixed>> */
    public function rules(): array
    {
        return [
            'category' => [
                'required',
                'string',
                'max:120',
                \Illuminate\Validation\Rule::exists('categories', 'name')->where(function ($query): void {
                    $query->where('is_active', true);
                    if ($this->route('product')) {
                        $query->orWhere('name', $this->route('product')->category);
                    }
                }),
            ],
            'name' => ['required', 'string', 'max:255'],
            'short_description' => ['required', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ];
    }
}
