<?php

namespace App\Http\Requests;

use App\Models\Clinic\LabRequest;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreLabRequest extends FormRequest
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
public function rules(): array
{
    $submitstatus = config('dn_constants.submitted_laboratory_status');
    $submissionStatuses = [
        config('dn_constants.on_appointed_laboratory_status'),
        config('dn_constants.in_chair_laboratory_status'),
    ];

    // Determine if the request is for an external laboratory
    $isExternal = $this->input('laboratory_type') === '1' || strtolower($this->input('laboratory_type')) === 'external';

    return [
        'dn_appointment_id'        => 'required',
        'laboratory_type'          => 'required',
        'doctor_id'                => 'required|exists:employes,id',
        'priority'                 => 'required',
        'laboratory_id'            => 'required|not_in:null,0',
        'result_date'              => 'required|date',

        // 🌟 EXTERNAL LAB FIELDS: Only validated/required if it IS external
        // 'lab_items'                => $isExternal ? 'required|array' : 'nullable|array',
        // 'lab_items.*'              => 'string',
        'cross_match_units'        => 'nullable|string|max:50',
        'histopathology_notes'     => 'nullable|string',
        'microbiology_notes'       => 'nullable|string',
        'other_notes'              => 'nullable|string',

        // 🌟 INTERNAL LAB FIELDS: Memos and charts are only required if it is NOT external
        'fixed_rosthodontics'      => !$isExternal ? 'required_without_all:removable_prostodontics,implant_supported_prosthodontics|array' : 'nullable|array',
        'fixed_memo'               => !$isExternal ? 'required_with:fixed_rosthodontics' : 'nullable|string',
        'fixed_rosthodontics_chart'=> 'nullable|string',

        'removable_prostodontics'  => !$isExternal ? 'required_without_all:fixed_rosthodontics,implant_supported_prosthodontics|array' : 'nullable|array',
        'removal_memo'             => !$isExternal ? 'required_with:removable_prostodontics' : 'nullable|string',
        'removable_prostodontics_chart' => 'nullable|string',

        'implant_supported_prosthodontics' => !$isExternal ? 'required_without_all:fixed_rosthodontics,removable_prostodontics|array' : 'nullable|array',
        'implant_memo'             => !$isExternal ? 'required_with:implant_supported_prosthodontics' : 'nullable|string',
        'implant_supported_prosthodontics_chart' => 'nullable|string',

        // General operational components
        'submission_chart'         => 'nullable|string',
        'submission_memo'          => 'nullable|string',
        'doctor_chart'             => 'nullable|string',
        'doctor_note'              => 'nullable|string',

        'laboratory_file_upload'   => 'nullable|array',
        'laboratory_file_upload.*' => 'file|mimes:jpg,jpeg,png,pdf|max:10240',
    ];
}

    /**
     * Standard JSON format overriding for AJAX compilation pipelines.
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'errors'  => $validator->errors()
        ], 422));
    }
}

