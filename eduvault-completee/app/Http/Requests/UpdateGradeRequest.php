<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateGradeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return session('admin_logged_in', false);
    }

    public function rules(): array
    {
        return [
            'score'   => ['required', 'numeric', 'min:0', 'max:100'],
            'remarks' => ['nullable', 'string', 'max:200'],
        ];
    }

    public function messages(): array
    {
        return [
            'score.required' => 'Score is required.',
            'score.numeric'  => 'Score must be a number.',
            'score.min'      => 'Score cannot be negative.',
            'score.max'      => 'Score cannot exceed 100.',
        ];
    }

    // Grade updates happen via inline AJAX-style form submit
    protected function failedValidation(Validator $validator): void
    {
        if ($this->expectsJson()) {
            throw new HttpResponseException(
                response()->json(['success' => false, 'errors' => $validator->errors()], 422)
            );
        }
        parent::failedValidation($validator);
    }
}
