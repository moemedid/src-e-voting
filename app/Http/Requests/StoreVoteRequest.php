<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreVoteRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'votes' => 'required|array',
            'votes.*' => 'required|exists:candidates,id'
        ];
    }

    public function messages()
    {
        return [
            'votes.required' => 'You must make a selection for each position.',
            'votes.*.required' => 'Please select a candidate for each position.',
            'votes.*.exists' => 'Invalid candidate selected.'
        ];
    }
}