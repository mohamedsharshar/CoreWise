<?php

namespace App\Http\Requests\Ats;

use Illuminate\Foundation\Http\FormRequest;

class UpdateScoresRequest extends FormRequest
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
            'applicant_id' => 'nullable|integer|exists:applicants,id',
            'company_id' => 'nullable|integer',
            'phone' => 'nullable|string',
            'email' => 'nullable|email',
            'job_id' => 'nullable|integer',
            'job_position' => 'nullable|string|max:255',
            'ats_score' => 'required|numeric|min:0|max:100',
            'recommendation' => 'required|string',
            'summary' => 'nullable|string',
        ];
    }
}
