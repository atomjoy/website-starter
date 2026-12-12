<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public const IMAGE_KEYS = [
        'company_logo',
        'company_banner',
        'og_image',
    ];

    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Firma
            'company_name'        => ['sometimes', 'nullable', 'string', 'max:255'],
            'company_nip'         => ['sometimes', 'nullable', 'string', 'max:20'],
            'company_email'       => ['sometimes', 'nullable', 'email', 'max:255'],
            'company_phone'       => ['sometimes', 'nullable', 'string', 'max:50'],
            'company_country'     => ['sometimes', 'nullable', 'string', 'max:100'],
            'company_street'      => ['sometimes', 'nullable', 'string', 'max:100'],
            'company_city'        => ['sometimes', 'nullable', 'string', 'max:100'],
            'company_postal'      => ['sometimes', 'nullable', 'string', 'max:100'],
            'company_logo'        => ['sometimes', 'nullable', 'image', 'max:2048'],
            'company_banner'      => ['sometimes', 'nullable', 'image', 'max:2048'],

            // SEO & Analytics
            'meta_title'          => ['sometimes', 'nullable', 'string', 'max:70'],
            'meta_description'    => ['sometimes', 'nullable', 'string', 'max:160'],
            'meta_keywords'       => ['sometimes', 'nullable', 'string', 'max:255'],
            'og_image'            => ['sometimes', 'nullable', 'image', 'max:2048'],
            'google_analytics_id' => ['sometimes', 'nullable', 'string', 'max:50'],
        ];
    }

    public function validatedPayload(): array
    {
        $validated = $this->validated();

        foreach (self::IMAGE_KEYS as $imageKey) {
            if (array_key_exists($imageKey, $validated) && ! $this->hasFile($imageKey)) {
                unset($validated[$imageKey]);
            }
        }

        return $validated;
    }
}
