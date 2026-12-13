<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreWorkoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['nullable', 'string', 'max:100'],
            'date' => ['required', 'date'],
            'template_id' => ['nullable', 'integer', 'exists:workout_templates,id'],
        ];
    }
}