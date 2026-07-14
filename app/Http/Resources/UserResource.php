<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin \App\Models\User
 */
class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'name_en' => $this->name_en,
            'username' => $this->username,
            'email' => $this->email,
            'avatar' => $this->avatar_url ?? null,
            'role' => $this->role,
            'company_id' => $this->company_id,
            'phone' => $this->phone,
            'phone_secondary' => $this->phone_secondary,
            'birth_date' => $this->birth_date?->format('Y-m-d'),
            'nationality' => $this->nationality,
            'gender' => $this->gender,
            'marital_status' => $this->marital_status,
            'national_id' => $this->national_id,
            'linkedin' => $this->linkedin,
            'city' => $this->city,
            'district' => $this->district,
            'street' => $this->street,
            'building_number' => $this->building_number,
            'zip_code' => $this->zip_code,
            'country' => $this->country,
            'job_title' => $this->job_title,
            'job_title_en' => $this->job_title_en,
            'department' => $this->department,
            'employee_id' => $this->employee_id,
            'hire_date' => $this->hire_date?->format('Y-m-d'),
            'employment_type' => $this->employment_type,
            'employment_status' => $this->employment_status,
            'skills' => $this->skills ?? [],
            'bio' => $this->bio,
            'years_of_service' => $this->years_of_service,
            'manager' => $this->whenLoaded('manager', function () {
                return [
                    'id' => $this->manager->id,
                    'name' => $this->manager->name,
                    'avatar' => $this->manager->avatar_url ?? null,
                    'job_title' => $this->manager->job_title,
                ];
            }),
            'company' => $this->whenLoaded('company', function () {
                return [
                    'id' => $this->company->id,
                    'name' => $this->company->name,
                ];
            }),
        ];
    }
}
