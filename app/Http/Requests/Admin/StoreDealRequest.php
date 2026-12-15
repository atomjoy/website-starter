<?php

namespace App\Http\Requests\Admin;

use App\Enums\DealStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDealRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'actual_value' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'estimated_value' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'status' => [Rule::in(DealStatus::values())],
            'lost_reason' => ['required_if:status,lost', 'nullable', 'string', 'max:255'],
            'note' => ['nullable', 'string', 'max:5000'],
            'user_id' => ['nullable', 'exists:users,id'],
            'backup_user_id' => ['nullable', 'exists:users,id'],
        ];
    }
}
