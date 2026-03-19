<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return session('admin_logged_in', false);
    }

    public function rules(): array
    {
        $studentId = $this->route('student')?->id;

        return [
            'first_name'  => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s\-]+$/u'],
            'last_name'   => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s\-]+$/u'],
            'roll_number' => ['required', 'string', 'max:20', 'unique:students,roll_number,' . $studentId, 'regex:/^[A-Za-z0-9\-]+$/'],
            'class'       => ['required', 'string', 'in:10-A,10-B,11-A,11-B,12-A,12-B'],
            'dob'         => ['nullable', 'date', 'before:today', 'after:1990-01-01'],
            'gender'      => ['required', 'in:Male,Female,Other'],
            'email'       => ['nullable', 'email:rfc', 'max:150', 'unique:students,email,' . $studentId],
            'parent_name' => ['nullable', 'string', 'max:150'],
            'contact'     => ['nullable', 'string', 'max:20', 'regex:/^[\+\d\s\-\(\)]+$/'],
            'status'      => ['required', 'in:Active,Inactive,On Leave'],
            'address'     => ['nullable', 'string', 'max:500'],
            // Grade updates
            'grades'             => ['nullable', 'array'],
            'grades.*'           => ['nullable', 'numeric', 'min:0', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required'    => 'First name is required.',
            'first_name.regex'       => 'First name may only contain letters, spaces, and hyphens.',
            'last_name.required'     => 'Last name is required.',
            'roll_number.unique'     => 'This roll number belongs to another student.',
            'roll_number.regex'      => 'Roll number may only contain letters, numbers, and hyphens.',
            'class.in'               => 'Selected class is not valid.',
            'dob.before'             => 'Date of birth must be in the past.',
            'email.unique'           => 'This email is already used by another student.',
            'contact.regex'          => 'Contact number contains invalid characters.',
            'grades.*.numeric'       => 'All scores must be numeric.',
            'grades.*.min'           => 'Scores cannot be negative.',
            'grades.*.max'           => 'Scores cannot exceed 100.',
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        if ($this->expectsJson()) {
            throw new HttpResponseException(
                response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors'  => $validator->errors(),
                ], 422)
            );
        }

        parent::failedValidation($validator);
    }
}
