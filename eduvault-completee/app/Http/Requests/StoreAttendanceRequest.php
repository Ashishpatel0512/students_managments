<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAttendanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return session('admin_logged_in', false);
    }

    public function rules(): array
    {
        return [
            'date'          => ['required', 'date', 'before_or_equal:today'],
            'attendance'    => ['required', 'array', 'min:1'],
            'attendance.*'  => ['required', 'in:Present,Absent,Late,Excused'],
            'remarks'       => ['nullable', 'array'],
            'remarks.*'     => ['nullable', 'string', 'max:200'],
        ];
    }

    public function messages(): array
    {
        return [
            'date.required'          => 'Attendance date is required.',
            'date.before_or_equal'   => 'Cannot record future attendance.',
            'attendance.required'    => 'Please mark attendance for at least one student.',
            'attendance.*.in'        => 'Invalid attendance status.',
        ];
    }
}
