<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * SECURITY TRAINING LAB - StoreProductRequest
 *
 * GOOD PRACTICE: This is the SECURE way to validate input using a FormRequest.
 * TRAINING: Compare this with the store() method in ProductController which has NO validation.
 *
 * Benefits of FormRequest:
 * - Validation rules are centralized and reusable
 * - Automatically returns 422 with errors on failure
 * - validated() method returns only validated fields (prevents mass assignment)
 * - authorize() method can centralize authorization logic
 */
class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * GOOD PRACTICE: Authorization in FormRequest - could check ownership/role here.
     */
    public function authorize(): bool
    {
        return auth()->check(); // Must be logged in
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * TRAINING: Compare these rules with the missing validation in store().
     */
    public function rules(): array
    {
        return [
            'name'        => ['required', 'string', 'max:255', 'min:2'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price'       => ['required', 'numeric', 'min:0', 'max:999999.99'],
            'stock'       => ['required', 'integer', 'min:0', 'max:99999'],
        ];
    }

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'name.required'  => 'Product name is required.',
            'price.required' => 'Price is required.',
            'price.numeric'  => 'Price must be a number.',
            'price.min'      => 'Price cannot be negative.',
        ];
    }
}
