<?php

namespace App\Http\Requests\Admin;

use App\Enums\DealStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateDealRequest extends FormRequest
{
    protected array $bantFields = ['has_budget', 'has_authority', 'has_defined_need', 'has_timeline'];

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'estimated_value' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'actual_value' => [
                'required_if:status,won',
                'numeric',
                'decimal:2',
                Rule::when($this->status === DealStatus::WON->value, ['gt:0'], ['min:0']),
            ],
            'status' => [Rule::in(DealStatus::values())],
            'lost_reason' => ['required_if:status,lost', 'nullable', 'string', 'max:255'],
            'user_id' => ['nullable', 'exists:users,id'],
            'backup_user_id' => ['nullable', 'exists:users,id'],
            'note' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
