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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        // {
        //     "origin": ["START_LATITUDE", "START_LONGITUDE"],
        //     "destination": ["END_LATITUDE", "END_LONGITUDE"]
        // }

        return [
            'origin' => 'required|array',
            'origin.*' => 'required|numeric',
            'destination' => 'required|array',
            'destination.*' => 'required|numeric'
        ];
    }
}
