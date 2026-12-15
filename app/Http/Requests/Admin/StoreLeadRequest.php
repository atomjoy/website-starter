<?php

namespace App\Http\Requests\Admin;

use App\Enums\LeadStatus;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreLeadRequest extends FormRequest
{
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
            'note' => ['nullable', 'string', 'max:5000'],
            'utm_source' => ['nullable', 'string', 'max:100'],
            'meta_data' => ['nullable', 'array'],
            'user_id' => ['nullable', 'exists:users,id'],
            'backup_user_id' => ['nullable', 'exists:users,id'],
            // 'status' => ['nullable', Rule::in(LeadStatus::values())],
        ];
    }
}
