<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;

class PatientSaveRequest extends FormRequest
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
    public function rules(Request $request)
    {
        $pt_id = $request->ptID;

        return [
            'title' => ['required'],
            'first_name' => ['required', 'regex:/^[\pL\/]+$/u', 'min:3', 'max:30'],
            'middle_name' => ['required', 'regex:/^[\pL\/]+$/u', 'min:3', 'max:30'],
            'last_name' => ['nullable', 'regex:/^[\pL\/]+$/u', 'min:3', 'max:30'],
            'gender' => ['required'],
            'age' => ['required', 'numeric'],
            'birth_date' => ['nullable', 'date'],
            'status' => ['required'],
            'blood_type' => ['required'],
            'reg_date' => ['required', 'date'],
            // 'nationality' => ['required'],
            'primary_phone_number' => ['nullable', 'required_without:secondary_phone_number', 'numeric', 'unique:dn_patients,phone_no1,' . $pt_id . ',id', 'regex:/^\+[0-9]{1,15}/'],
            'secondary_phone_number' => ['nullable', 'required_without:primary_phone_number', 'numeric', 'regex:/^\+[0-9]{1,15}/'],
            'email' => ['nullable', 'email'],
            'country' => ['required'],
            'region' => ['required_if:country,==,'.config('dn_constants.patient_default_country')],
            'zone' =>  ['required_if:country,==,'.config('dn_constants.patient_default_country')],
            'kebelle' => ['nullable', 'min:3', 'max:12'],
            'house_no' => ['nullable', 'min:3', 'max:12'],
            'street_address' => ['nullable', 'min:3', 'max:100'],
            'emergency_full_name' => ['nullable', 'regex:/^[\pL\s\/]+$/u', 'min:3', 'max:30'],
            'emergency_phone_no' => ['nullable', 'numeric', 'regex:/^\+[0-9]{1,15}/'],
            'emergency_street_address' => ['nullable', 'min:3', 'max:100'],
            'occupation' => ['required'],
            'marital_status' => ['required'],
            'religion' => ['nullable'],
            'language' => ['required'],
            'photo' => ['nullable', 'file', 'image', 'mimes:jpeg,png,jpg,svg', 'max:4096'],
            'id_scan' => ['nullable', 'file', 'mimetypes:image/jpeg,image/png,image/jpg,image/svg,application/pdf', 'max:4096'],
            'other_languages' => ['nullable', 'array'],
            'drn_no' => ['required', 'unique:dn_patients,drn_no,' . $pt_id . ',id'],
        ];
    }
}

