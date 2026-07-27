<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSubscriptionRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'address' => 'required|string',
            'post_code' => 'nullable|string|max:20',
            'city' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'delivery_time' => 'nullable|string|max:255',
            'delivery_date' => 'nullable|string|max:255',
            'duration' => 'nullable|integer|min:1',
            'quantity' => 'nullable|integer|min:1',
            'portions' => 'nullable|integer|min:1',
            'started_at' => 'nullable|date',
            'catering_package_id' => 'required|integer',
            'catering_tier_id' => 'required|integer',
            'proof' => 'nullable',
        ];
    }
}
