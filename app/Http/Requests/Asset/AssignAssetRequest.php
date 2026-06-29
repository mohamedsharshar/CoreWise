<?php

namespace App\Http\Requests\Asset;

use Illuminate\Foundation\Http\FormRequest;

class AssignAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'notes' => 'nullable|array',
            'notes.en' => 'nullable|string',
            'notes.ar' => 'nullable|string',
        ];
    }
}
