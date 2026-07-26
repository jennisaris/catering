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
            'post_code' => 'required|string|max:20',
            'city' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'delivery_time' => 'required|string|max:255',
            'duration' => 'required|integer|min:1',
            'quantity' => 'required|integer|min:1',
            'started_at' => 'required|date',
            'catering_package_id' => 'required|exists:catering_packages,id',
            'catering_tier_id' => 'required|exists:catering_tiers,id',
            'proof' => 'required|image|mimes:png,jpg,jpeg|max:2048',
        ];
    }
}
