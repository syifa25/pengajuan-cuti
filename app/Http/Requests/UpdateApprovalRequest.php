<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateApprovalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $approvalId = $this->route('approval');

        return [
            'leave_request_id' => [
                'required',
                'integer',
                'exists:leave_requests,id',
            ],
            'approver_id' => [
                'required',
                'integer',
                'exists:users,id',
            ],
            'stage' => [
                'required',
                'integer',
                'in:1,2',
                Rule::unique('approvals', 'stage')
                    ->where(fn ($query) => $query->where(
                        'leave_request_id',
                        $this->leave_request_id
                    ))
                    ->ignore($approvalId),
            ],
            'decision' => [
                'required',
                'string',
                'in:pending,approved,rejected',
            ],
            'notes' => ['nullable', 'string', 'max:255'],
            'decided_at' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'leave_request_id.required' => 'LEAVE_REQUEST_ID_REQUIRED',
            'leave_request_id.exists' => 'LEAVE_REQUEST_NOT_FOUND',
            'approver_id.required' => 'APPROVER_ID_REQUIRED',
            'approver_id.exists' => 'APPROVER_NOT_FOUND',
            'stage.required' => 'STAGE_REQUIRED',
            'stage.in' => 'STAGE_MUST_BE_1_OR_2',
            'stage.unique' => 'APPROVAL_STAGE_ALREADY_EXISTS',
            'decision.required' => 'DECISION_REQUIRED',
            'decision.in' => 'DECISION_INVALID',
            'notes.string' => 'NOTES_MUST_BE_STRING',
            'notes.max' => 'NOTES_MAX_255',
            'decided_at.date' => 'DECIDED_AT_INVALID',
        ];
    }
}