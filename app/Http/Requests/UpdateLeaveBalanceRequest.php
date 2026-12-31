<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLeaveBalanceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $leaveBalanceId = $this->route('leave_balance');

        return [
            'user_id' => ['required', 'integer', 'exists:users,id'],
            'leave_type_id' => ['required', 'integer', 'exists:leave_types,id'],
            'year' => [
                'required',
                'integer',
                'digits:4',
                Rule::unique('leave_balances', 'year')
                    ->where(fn ($query) => $query
                        ->where('user_id', $this->user_id)
                        ->where('leave_type_id', $this->leave_type_id))
                    ->ignore($leaveBalanceId),
            ],
            'remaining' => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'USER_ID_REQUIRED',
            'user_id.exists' => 'USER_NOT_FOUND',
            'leave_type_id.required' => 'LEAVE_TYPE_ID_REQUIRED',
            'leave_type_id.exists' => 'LEAVE_TYPE_NOT_FOUND',
            'year.required' => 'YEAR_REQUIRED',
            'year.integer' => 'YEAR_MUST_BE_INTEGER',
            'year.digits' => 'YEAR_MUST_BE_4_DIGITS',
            'remaining.required' => 'REMAINING_REQUIRED',
            'remaining.integer' => 'REMAINING_MUST_BE_INTEGER',
            'remaining.min' => 'REMAINING_MIN_0',
            'year.unique' => 'LEAVE_BALANCE_ALREADY_EXISTS',
        ];
    }
}