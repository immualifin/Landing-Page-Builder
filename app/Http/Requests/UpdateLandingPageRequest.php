<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateLandingPageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => ['required', 'string', 'max:255', 'alpha_dash', Rule::unique('landing_pages', 'slug')->ignore($this->route('landing_page'))],
            'meta_pixel_id' => 'nullable|string|max:255',
            'headline' => 'required|string|max:255',
            'subheadline' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'hero_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'product_image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'price' => 'required|numeric|min:0',
            'original_price' => 'nullable|numeric|min:0',
            'cta_text' => 'nullable|string|max:255',
            'cta_whatsapp' => 'nullable|string|max:255',
            'benefits' => 'nullable|array',
            'benefits.*' => 'nullable|string|max:255',
            'testimonials' => 'nullable|array',
            'testimonials.*.name' => 'required_with:testimonials|string|max:255',
            'testimonials.*.message' => 'required_with:testimonials|string|max:500',
            'footer_text' => 'nullable|string|max:255',
            'is_active' => 'boolean',
        ];
    }
}