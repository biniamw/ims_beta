<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RelativesSaveRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'rel_type' => ['required', 'array'],
            'rel_id' => ['required', 'array'],
            'rel_relation' => ['required', 'array'],
        ];
    }
}
