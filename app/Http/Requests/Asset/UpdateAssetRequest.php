<?php

namespace App\Http\Requests\Asset;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAssetRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name.ar' => 'required|string|max:255',
            'name.en' => 'required|string|max:255',
            'serial_number' => 'nullable|string|max:255',
            'asset_type' => 'nullable|string|max:100',
            'purchase_date' => 'nullable|date',
            'warranty_expiry' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'notes.ar' => 'nullable|string',
            'notes.en' => 'nullable|string',
            'status' => 'nullable|in:available,assigned,maintenance,lost',
        ];
    }
}
