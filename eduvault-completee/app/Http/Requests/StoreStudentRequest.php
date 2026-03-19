<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return session('admin_logged_in', false);
    }

    public function rules(): array
    {
        return [
            'first_name'  => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s\-]+$/u'],
            'last_name'   => ['required', 'string', 'min:2', 'max:100', 'regex:/^[\pL\s\-]+$/u'],
            'roll_number' => ['required', 'string', 'max:20', 'unique:students,roll_number', 'regex:/^[A-Za-z0-9\-]+$/'],
            'class'       => ['required', 'string', 'in:10-A,10-B,11-A,11-B,12-A,12-B'],
            'dob'         => ['nullable', 'date', 'before:today', 'after:1990-01-01'],
            'gender'      => ['required', 'in:Male,Female,Other'],
            'email'       => ['nullable', 'email:rfc,dns', 'max:150', 'unique:students,email'],
            'parent_name' => ['nullable', 'string', 'max:150'],
            'contact'     => ['nullable', 'string', 'max:20', 'regex:/^[\+\d\s\-\(\)]+$/'],
            'status'      => ['required', 'in:Active,Inactive,On Leave'],
            'address'     => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'first_name.required'    => 'First name is required.',
            'first_name.regex'       => 'First name may only contain letters, spaces, and hyphens.',
            'last_name.required'     => 'Last name is required.',
            'last_name.regex'        => 'Last name may only contain letters, spaces, and hyphens.',
            'roll_number.required'   => 'Roll number is required.',
            'roll_number.unique'     => 'This roll number is already assigned to another student.',
            'roll_number.regex'      => 'Roll number may only contain letters, numbers, and hyphens.',
            'class.required'         => 'Please select a class.',
            'class.in'               => 'Selected class is not valid.',
            'dob.before'             => 'Date of birth must be in the past.',
            'dob.after'              => 'Date of birth seems too far in the past.',
            'gender.required'        => 'Please select a gender.',
            'gender.in'              => 'Invalid gender selection.',
            'email.email'            => 'Please enter a valid email address.',
            'email.unique'           => 'This email is already registered.',
            'contact.regex'          => 'Contact number contains invalid characters.',
            'status.required'        => 'Please select an enrollment status.',
            'status.in'              => 'Invalid status selected.',
        ];
    }

    public function attributes(): array
    {
        return [
            'first_name'  => 'first name',
            'last_name'   => 'last name',
            'roll_number' => 'roll number',
            'dob'         => 'date of birth',
            'parent_name' => 'parent name',
        ];
    }

    // Return JSON on API, redirect on web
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

    protected function failedAuthorization(): void
    {
        throw new HttpResponseException(
            redirect()->route('auth.login')->with('error', 'You must be logged in.')
        );
    }
}
