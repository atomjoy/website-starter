<?php

namespace App\Http\Requests\Admin;

use App\Support\Normalize;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveSeoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->filled('url')) {            
            $this->merge(['url' => Normalize::url($this->input('url'))]);
        }

        foreach (['schema', 'breadcrumbs'] as $jsonField) {
            $val = $this->input($jsonField);
            if (is_string($val)) {
                $trimmed = trim($val);
                $this->merge([
                    $jsonField => $trimmed === '' ? null : json_decode($trimmed, true),
                ]);
            }
        }
    }

    public function rules(): array
    {
        $seoId = $this->route('seo')?->id;

        return [
            'url'            => [
                'required',
                'string',
                'max:255',
                Rule::unique('seos', 'url')->ignore($seoId),
            ],
            'title'          => ['nullable', 'string', 'max:70'],
            'description'    => ['nullable', 'string', 'max:160'],
            'keywords'       => ['nullable', 'string', 'max:255'],
            'robots'         => ['nullable', 'string', 'max:100'],
            'canonical'      => ['nullable', 'url', 'max:255'],
            'og_title'       => ['nullable', 'string', 'max:95'],
            'og_description' => ['nullable', 'string', 'max:200'],
            'og_image'       => ['nullable', 'string', 'max:255'],
            'schema'         => ['nullable', 'array'],
            'breadcrumbs'    => ['nullable', 'array'],            
        ];
    }
}
