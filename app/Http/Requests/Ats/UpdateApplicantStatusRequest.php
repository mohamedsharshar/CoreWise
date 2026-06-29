<?php

namespace App\Http\Requests\Ats;

use Illuminate\Foundation\Http\FormRequest;

class UpdateApplicantStatusRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => 'required|in:new,reviewing,shortlisted,interview,rejected,hired',
            'notes' => 'nullable|array',
            'notes.en' => 'nullable|string',
            'notes.ar' => 'nullable|string',
        ];
    }
}
