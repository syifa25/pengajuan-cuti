<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHolidayRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'date' => ['required', 'date'],
            'name' => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'date.required' => 'HOLIDAY_DATE_REQUIRED',
            'date.date' => 'HOLIDAY_DATE_INVALID',
            'name.required' => 'HOLIDAY_NAME_REQUIRED',
            'name.string' => 'HOLIDAY_NAME_MUST_BE_STRING',
            'name.max' => 'HOLIDAY_NAME_MAX_255',
        ];
    }
}