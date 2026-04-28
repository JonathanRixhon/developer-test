<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $rules = [
            'items' => 'required|array',
            'items.*.qty' => 'nullable|integer|min:0',
            'items.*.product_id' => 'required|exists:products,id',
        ];

        if (!auth()->check()) {
            $rules['email'] = 'required|email|unique:customers';
        }

        return $rules;
    }

    protected function prepareForValidation(): void
    {
        $items = $this->input('items');
        if (! ($items && is_array($items))) {
            return;
        }

        $filtered = array_filter(
            $items,
            fn ($item) => is_array($item) && isset($item['qty']) && $item['qty']
        );

        $this->merge(['items' => $filtered]);
    }
}
