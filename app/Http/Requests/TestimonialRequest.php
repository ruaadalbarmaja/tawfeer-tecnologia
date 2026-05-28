<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'client_name' => ['required', 'string', 'max:255'],
            'client_position' => ['nullable', 'string', 'max:255'],
            'client_company' => ['nullable', 'string', 'max:255'],
            'testimonial' => ['required', 'string'],
            'client_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:10240'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'order' => ['required', 'integer', 'min:0'],
            'is_active' => ['boolean'],
        ];

        if ($this->isMethod('PUT') || $this->isMethod('PATCH')) {
            $rules['client_image'] = ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:10240'];
        }

        return $rules;
    }
}
