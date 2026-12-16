<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePageRequest extends FormRequest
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
            'title' => 'required|max:100',
            'slug' => ['required', 'max:255', Rule::unique('pages')->ignore($this->page->id)],
            'link_name' => ['required', 'max:100'],
            'description' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:65000'],
            // Display
            'show_form' => ['boolean'],
            'show_menu' => ['boolean'],
            'show_footer' => ['boolean'],
            // Place
            'footer' => ['boolean'],
            'header' => ['boolean'],
        ];
    }
}
