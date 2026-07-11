<?php

namespace App\Http\Requests;

use Illuminate\Database\Query\Builder;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class AppointmentSaveRequest extends FormRequest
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
    public function rules(Request $request)
    {
        $patientId = $request->patient_id;
        $apptDate = $request->appointment_date;
        $forConsultancy = $request->boolean('forConsultancy');
        $rules = [
            'chief_complaint' => ['required'],
            'appointment_type' => ['required'],
            'appointment_mode' => ['required'],
            'appointment_date' => ['required', 'date'],
            'forConsultancy' => ['sometimes', 'boolean'],
        ];

        // Conditional validation based on forConsultancy checkbox
        if ($forConsultancy) {
            // When checkbox is checked - require patient name, phone, and gender
            $formattedPhone = $this->formatPhoneNumber($request->pateintphone);

            $rules['pateintname'] = ['required', 'string', 'max:255'];
            $rules['pateintphone'] = [
                'required',
                'string',
                'max:20',
                'regex:/^(\+2519\d{8}|2519\d{8}|09\d{8}|9\d{8})$/',
                // Check if phone exists in patients table (phone_no1 and phone_no2)
                function ($attribute, $value, $fail) use($formattedPhone) {
                    $exists = DB::table('dn_patients')
                        ->where(function ($query) use($formattedPhone) {
                            $query->where('phone_no1', $formattedPhone)
                                ->orWhere('phone_no2', $formattedPhone);
                        })
                        ->exists();

                    if ($exists) {
                        $fail('This phone number is already registered with an existing patient. Please select the patient from the list instead.');
                    }
                },
                // Check if this phone already has an appointment on the same date
                function ($attribute, $value, $fail) use($formattedPhone, $apptDate, $request) {
                    $exists = DB::table('dn_appointments')
                        ->where('pateintphoneno', $formattedPhone)
                        ->where('appointment_date', $apptDate)
                        ->whereNotIn('status', [
                            config('dn_constants.completed_appointment_status'),
                            config('dn_constants.expired_appointment_status')
                        ])
                        ->when($request->appointmentID, function ($query, $appointmentID) {
                            return $query->where('id', '!=', $appointmentID);
                        })
                        ->exists();

                    if ($exists) {
                        $fail('This phone number already has an appointment on the selected date.');
                    }
                }
            ];
            $rules['gender'] = ['required', 'in:1,2'];
        } else {
            // When checkbox is unchecked - require patient_id with unique validation
            $rules['patient_id'] = ['required'];
            // $rules['patient_id'] = [
            //     'required',
            //     Rule::unique('dn_appointments')->where(function ($query) use ($patientId, $request) {
            //         return $query->where('patient_id', $patientId)
            //             ->whereNotIn('status', [
            //                 config('dn_constants.completed_appointment_status'),
            //                 config('dn_constants.expired_appointment_status'),
            //                 config('dn_constants.cancelled_appointment_status'),
            //             ]);
            //     })->ignore($request->appointmentID, 'id')
            // ];
        }

        return $rules;
    }

    public function messages() {
        return [
            'patient_id.unique' => 'This Patient already has an appointment on the selected Date',
            'pateintname.required' => 'Patient Name is required for consultation appointments',
            'pateintphone.required' => 'Patient Phone Number is required for consultation appointments',
            'pateintphone.regex' => 'Please enter a valid Ethiopian mobile number starting with +251, 251, 09, or 9 followed by 8 digits',
            'gender.required' => 'Gender is required for consultation appointments',
            'patient_id.required' => 'Patient selection is required',
            'appointment_mode.required' => 'Appointment mode is required',
            'gender.in' => 'Please select a valid gender',
            'chief_complaint.required' => 'Primary reason is required',
        ];
    }
    public function attributes()
    {
        return [
            'pateintname' => 'Patient Name',
            'pateintphone' => 'Patient Phone Number',
            'patient_id' => 'Patient',
            'gender' => 'Gender',
            'appointment_mode' => 'Appointment Mode',
        ];
    }

    /**
     * Prepare the data for validation.
     *
     * @return void
     */
    protected function prepareForValidation()
    {
        // Format phone number if it exists and consultancy is checked
        if ($this->boolean('forConsultancy') && $this->has('pateintphone')) {
            $this->merge([
                'pateintphone' => $this->formatPhoneNumber($this->pateintphone)
            ]);
        }
    }

    /**
     * Format Ethiopian phone number to +251 format to match database storage
     */
    private function formatPhoneNumber($phone)
    {
        if (empty($phone)) {
            return $phone;
        }

        // Remove any non-digit characters except +
        $cleaned = preg_replace('/[^0-9+]/', '', $phone);

        // Convert all formats to +251911223344 format
        if (str_starts_with($cleaned, '+2519') && strlen($cleaned) === 13) {
            // +251912345678 -> keep as is (already in correct format)
            return $cleaned;
        } elseif (str_starts_with($cleaned, '2519') && strlen($cleaned) === 12) {
            // 251912345678 -> +251912345678
            return '+' . $cleaned;
        } elseif (str_starts_with($cleaned, '09') && strlen($cleaned) === 10) {
            // 0912345678 -> +251912345678
            return '+251' . substr($cleaned, 1);
        } elseif (str_starts_with($cleaned, '9') && strlen($cleaned) === 9) {
            // 912345678 -> +251912345678
            return '+251' . $cleaned;
        }

        // Return original if no pattern matches
        return $phone;
    }
}