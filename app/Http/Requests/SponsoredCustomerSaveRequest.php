<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SponsoredCustomerSaveRequest extends FormRequest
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
            'cus_sponsor_type' => ['required'],
            'full_name' => ['required'],
            'mobile_no' => ['required'],
            'customer_id' => ['required'],
            'id_expiry_date' => ['required', 'date'],
            'sponsor_company_id' => ['required'],
            'customer_status' => ['required'],
            'id_attachment' => ['nullable', 'file', 'mimetypes:application/pdf'],
        ];
    }
}
