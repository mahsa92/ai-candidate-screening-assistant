<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ScreeningRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'job_description' => ['required', 'string', 'min:1'],
            'cv_text' => ['required', 'string', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'job_description.required' => 'Please paste a job description.',
            'cv_text.required' => 'Please paste the candidate\'s CV text.',
        ];
    }
}
