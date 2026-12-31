<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateLeaveRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'leave_type_id' => ['required', 'integer', 'exists:leave_types,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string', 'max:1000'],
            'status' => ['required', 'string', 'in:pending,approved,rejected'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'USER_ID_REQUIRED',
            'user_id.exists' => 'USER_NOT_FOUND',
            'leave_type_id.required' => 'LEAVE_TYPE_ID_REQUIRED',
            'leave_type_id.exists' => 'LEAVE_TYPE_NOT_FOUND',
            'start_date.required' => 'START_DATE_REQUIRED',
            'start_date.date' => 'START_DATE_INVALID',
            'end_date.required' => 'END_DATE_REQUIRED',
            'end_date.date' => 'END_DATE_INVALID',
            'end_date.after_or_equal' => 'END_DATE_MUST_BE_AFTER_OR_EQUAL_START_DATE',
            'reason.required' => 'REASON_REQUIRED',
            'reason.string' => 'REASON_MUST_BE_STRING',
            'reason.max' => 'REASON_MAX_1000',
            'status.required' => 'STATUS_REQUIRED',
            'status.in' => 'STATUS_INVALID',
        ];
    }
}