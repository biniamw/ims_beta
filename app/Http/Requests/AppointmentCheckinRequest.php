<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AppointmentCheckinRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Note: Authorization logic moved to Controller/Middleware.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            // Ensure at least one professional is assigned
            'assigned_nurse'  => ['required_without:assigned_doctor', 'nullable', 'integer'],
            'assigned_doctor' => ['required_without:assigned_nurse', 'nullable', 'integer'],
            // Validating 0 (Normal) or 1 (Priority)
            'is_priority'     => ['required', 'in:0,1,2,3'],
            // Room numbers are now completely optional
            'nurse_room_no'   => ['nullable', 'string', 'max:50'],
            'doctor_room_no'  => ['nullable', 'string', 'max:50'],
        ];
    }
    /**
     * Professional error messages in English.
     */
    public function messages(): array
    {
        return [
            'is_priority.required' => 'Please select the priority status.',
            'is_priority.in'       => 'Priority must be 0 for Normal, 1 for Priority, 2 for Critical, or 3 for Emergency.',
            'assigned_nurse.required_without'  => 'A nurse must be assigned if no doctor is selected.',
            'assigned_doctor.required_without' => 'A doctor must be assigned if no nurse is selected.',
        ];
    }
}