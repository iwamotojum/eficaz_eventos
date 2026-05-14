<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'max:255'],
            'description' => ['required'],
            'starts_at' => ['required', 'date', 'after:now'],
            'location' => ['required', 'max:255'],
            'capacity' => ['nullable', 'integer', 'min:1'],
        ];
    }
}
