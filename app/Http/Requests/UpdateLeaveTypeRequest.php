<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateLeaveTypeRequest extends FormRequest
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
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'quota' => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'NAME_REQUIRED',
            'name.string' => 'NAME_MUST_BE_STRING',
            'name.max' => 'NAME_MAX_255',
            'quota.required' => 'QUOTA_REQUIRED',
            'quota.integer' => 'QUOTA_MUST_BE_INTEGER',
            'quota.min' => 'QUOTA_MIN_0',
        ];
    }
}
