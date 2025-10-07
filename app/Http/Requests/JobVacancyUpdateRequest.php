<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JobVacancyUpdateRequest extends FormRequest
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
            'title' => 'bail|required|string|max:255',
            'location' => 'required|string|max:255',
            'salary' => 'required|numeric|min:0',
            'type' => 'required|string|max:255',
            'description' => 'required|string',
            'companyId' => 'required|string|max:255',
            'jobCategoryId' => 'required|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'The job title field is required.',
            'title.string' => 'The job title must be a string.',
            'title.max' => 'The job title may not be greater than 255 characters.',
            'location.required' => 'The job location field is required.',
            'location.string' => 'The job location must be a string.',
            'location.max' => 'The job location may not be greater than 255 characters.',
            'salary.required' => 'The salary field is required.',
            'salary.numeric' => 'The salary must be a number.',
            'salary.min' => 'The salary must be at least 0.',
            'type.required' => 'The job type field is required.',
            'type.string' => 'The job type must be a string.',
            'type.max' => 'The job type may not be greater than 50 characters.',
            'description.required' => 'The job description field is required.',
            'description.string' => 'The job description must be a string.',
            'description.max' => 'The job description may not be greater than 65535 characters.',
            'jobCategoryId.required' => 'The job category field is required.',
            'jobCategoryId.exists' => 'The selected job category does not exist.',
            'companyId.required' => 'The company ID field is required.',
            'companyId.exists' => 'The selected company does not exist.',
        ];
    }
}