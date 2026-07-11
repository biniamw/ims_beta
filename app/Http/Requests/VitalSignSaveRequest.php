<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VitalSignSaveRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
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
            // 'blood_pressure' => ['required_without_all:pulse,blood_sugar_level,random_blood_sugar,weight,temperature'],
            // 'pulse' => ['required_without_all:blood_pressure,blood_sugar_level,random_blood_sugar,weight,temperature'],
            // 'blood_sugar_level' => ['required_without_all:blood_pressure,pulse,random_blood_sugar,weight,temperature'],
            // 'random_blood_sugar' => ['required_without_all:blood_pressure,pulse,blood_sugar_level,weight,temperature'],
            // 'weight' => ['required_without_all:blood_pressure,pulse,blood_sugar_level,random_blood_sugar,temperature'],
            // 'temperature' => ['required_without_all:blood_pressure,pulse,blood_sugar_level,random_blood_sugar,weight'],
        ];
    }
}
