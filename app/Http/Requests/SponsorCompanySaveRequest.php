<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SponsorCompanySaveRequest extends FormRequest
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
            'sponsor_type' => ['required'],
            'company_name' => ['required'],
            'contract_no' => ['required'],
            'contract_duration' => ['required'],
            'contract_start_date' => ['required', 'date'],
            'contract_end_date' => ['required', 'date'],
            'company_status' => ['required'],
            'contract_attachment' => ['nullable', 'file', 'mimetypes:application/pdf'],
        ];
    }
}
