<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateElectionRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date|after:now',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:upcoming,active,completed,cancelled',
            'is_published' => 'boolean'
        ];
    }

    public function messages()
    {
        return [
            'name.required' => 'Election name is required.',
            'start_date.after' => 'Start date must be in the future.',
            'end_date.after' => 'End date must be after start date.'
        ];
    }
}