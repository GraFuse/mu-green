<?php

namespace App\Http\Requests\Faculty;

use Illuminate\Foundation\Http\FormRequest;

class GeneralInfoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->canEditFacultyData() ?? false;
    }

    public function rules(): array
    {
        return [
            'location_id' => ['required', 'exists:locations,id'],
            'address' => ['nullable', 'string'],
            'gps_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'gps_lng' => ['nullable', 'numeric', 'between:-180,180'],
            'description' => ['nullable', 'string'],
            'env_policy_url' => ['nullable', 'url'],
            'env_award_text' => ['nullable', 'string', 'max:500'],
            'env_award_url' => ['nullable', 'url'],
            'env_project_url' => ['nullable', 'url'],
            'total_area_sqm' => ['nullable', 'numeric', 'min:0'],
            'green_horizontal_sqm' => ['nullable', 'numeric', 'min:0'],
            'green_vertical_sqm' => ['nullable', 'numeric', 'min:0'],
            'parking_sqm' => ['nullable', 'numeric', 'min:0'],
            'students' => ['nullable', 'integer', 'min:0'],
            'staff' => ['nullable', 'integer', 'min:0'],
            'visitors' => ['nullable', 'integer', 'min:0'],
            'contractors' => ['nullable', 'integer', 'min:0'],
            'pr_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:20480'],
        ];
    }
}
