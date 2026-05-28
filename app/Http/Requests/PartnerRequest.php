<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PartnerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'website' => ['nullable', 'url', 'max:255'],
            'order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];

        if ($this->isMethod('POST')) {
            $rules['logo'] = ['required', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:2048'];
        } else {
            $rules['logo'] = ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:2048'];
        }

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'name' => 'اسم الشريك',
            'logo' => 'الشعار',
            'description' => 'الوصف',
            'website' => 'الموقع الإلكتروني',
            'order' => 'الترتيب',
            'is_active' => 'الحالة',
        ];
    }
}
