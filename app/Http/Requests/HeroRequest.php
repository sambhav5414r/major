<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class HeroRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'            => 'required|string|max:255',
            'subtitle'         => 'required|string|max:255',
            'subtitle_class'   => 'nullable|string|max:255',
            'description'      => 'required|string',
            'image'            => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'gradient_class'   => 'nullable|string|max:255',
            'status'           => 'required|boolean',
            'position'         => 'nullable|integer',

            'link_url.*'       => 'nullable|string|max:255',
            'link_title.*'     => 'nullable|string|max:255',
            'link_class.*'     => 'nullable|string',
        ];
    }
}
