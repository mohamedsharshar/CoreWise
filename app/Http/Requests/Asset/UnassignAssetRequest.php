<?php

namespace App\Http\Requests\Asset;

use Illuminate\Foundation\Http\FormRequest;

class UnassignAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'condition_on_return' => 'nullable|string|max:255',
            'notes' => 'nullable|array',
            'notes.en' => 'nullable|string',
            'notes.ar' => 'nullable|string',
        ];
    }
}
