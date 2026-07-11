<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FileSaveRequest extends FormRequest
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
            'file_attachment' => ['nullable', 'file', 'mimetypes:application/pdf,image/png,image/jpeg'],
            'file_attachment_temp' => ['required'],
            // 'file_description' => ['required'],
            'upload_date' => ['required', 'date'],
        ];
    }
}
