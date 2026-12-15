<?php

namespace App\Http\Requests\Admin;

use App\Enums\LeadStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class UpdateLeadRequest extends FormRequest
{
    protected array $bantFields = ['has_budget', 'has_authority', 'has_defined_need', 'has_timeline'];

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'cost' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'phone' => ['nullable', 'string', 'max:50'],
            'company' => ['nullable', 'string', 'max:255'],
            'message' => ['nullable', 'string', 'max:5000'],
            'status' => ['nullable', Rule::in(LeadStatus::values())],
            'utm_source' => ['nullable', 'string', 'max:100'],
            'note' => ['nullable', 'string', 'max:5000'],
            'meta_data' => ['nullable', 'array'],
            'user_id' => ['nullable', 'exists:users,id'],
            'backup_user_id' => ['nullable', 'exists:users,id'],
            'score' => ['nullable', 'numeric', 'min:0', 'max:10'],
            'has_budget'       => ['accepted_if:status,qualified', 'boolean'],
            'has_authority'    => ['accepted_if:status,qualified', 'boolean'],
            'has_defined_need' => ['accepted_if:status,qualified', 'boolean'],
            'has_timeline'     => ['accepted_if:status,qualified', 'boolean'],
            'note_has_budget'       => 'required_if:has_budget,true|nullable|string|max:255',
            'note_has_authority'    => 'required_if:has_authority,true|nullable|string|max:255',
            'note_has_defined_need' => 'required_if:has_defined_need,true|nullable|string|max:255',
            'note_has_timeline'     => 'required_if:has_timeline,true|nullable|string|max:255',
        ];
    }

    public function messages(): array
    {
        return [
            // Status block message
            'status.prohibited' => 'The status can only be changed to Qualified if the qualification level is 3 or higher.',

            // Checkboxes messages (when status is qualified)
            'has_budget.required_if'       => 'The budget field is required when status is Qualified.',
            'has_authority.required_if'    => 'The authority field is required when status is Qualified.',
            'has_defined_need.required_if' => 'The defined need field is required when status is Qualified.',
            'has_timeline.required_if'     => 'The timeline field is required when status is Qualified.',

            // Notes messages (when checkbox is checked)
            'note_has_budget.required_if'       => 'Please provide details for the budget.',
            'note_has_authority.required_if'    => 'Please provide details for the authority.',
            'note_has_defined_need.required_if' => 'Please provide details for the defined need.',
            'note_has_timeline.required_if'     => 'Please provide details for the timeline.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $willBeQualified = (strtolower($this->input('status')) === LeadStatus::QUALIFIED->value);
            if ($willBeQualified) {
                $calculatedLevel = 0;
                foreach ($this->bantFields as $field) {
                    if ($this->boolean($field) === true) {
                        $calculatedLevel++;
                    }
                }
                if ($calculatedLevel < 4) {
                    $validator->errors()->add(
                        'status',
                        'The status can only be changed to Qualified if at least 4 qualification criteria are met.'
                    );
                }
            }
        });
    }
}
