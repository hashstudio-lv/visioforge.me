<?php

namespace App\Http\Requests;

use App\Enums\ProductCategory;
use App\Enums\ProductStyle;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductFilterRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'category' => ['nullable', 'array'],
            'category.*' => ['required', 'string', Rule::enum(ProductCategory::class)],
            'style' => ['nullable', 'array'],
            'style.*' => ['required', 'string', Rule::enum(ProductStyle::class)],
            'search' => ['nullable', 'string'],
        ];
    }
}
