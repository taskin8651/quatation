<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreQuotationTemplateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'layout' => ['required', 'in:modern,corporate,minimal,it-services,hardware'],
            'config.primary_color' => ['nullable', 'string', 'max:20'],
            'config.font' => ['nullable', 'string', 'max:100'],
            'config.show_bank_details' => ['sometimes', 'boolean'],
            'config.show_signature' => ['sometimes', 'boolean'],
            'config.show_notes' => ['sometimes', 'boolean'],
            'is_default' => ['sometimes', 'boolean'],
            'status' => ['sometimes', 'boolean'],
        ];
    }
}
