<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Services\FileSecurityService;

class FileUploadRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'file' => [
                'required',
                'file',
                'max:10240', // 10MB default
                function ($attribute, $value, $fail) {
                    if (!$value) {
                        return;
                    }

                    $securityService = app(FileSecurityService::class);
                    $validation = $securityService->validateFile($value, $this->input('category', 'document'));

                    if (!$validation['valid']) {
                        $fail($validation['error']);
                    }
                },
            ],
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'category' => 'sometimes|required|string',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'file.required' => 'الرجاء اختيار ملف للرفع.',
            'file.file' => 'الملف المرفوع غير صالح.',
            'file.max' => 'حجم الملف كبير جداً. الحد الأقصى 10 ميجابايت.',
            'title.required' => 'الرجاء إدخال عنوان للملف.',
            'title.max' => 'العنوان طويل جداً.',
            'description.max' => 'الوصف طويل جداً.',
        ];
    }

    /**
     * Configure the validator instance.
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->hasFile('file')) {
                $file = $this->file('file');
                
                // Additional security checks
                $securityService = app(FileSecurityService::class);
                
                // If it's an image, validate it properly
                if (str_starts_with($file->getMimeType(), 'image/')) {
                    $imageValidation = $securityService->validateImage($file);
                    if (!$imageValidation['valid']) {
                        $validator->errors()->add('file', $imageValidation['error']);
                    }
                }
            }
        });
    }
}
