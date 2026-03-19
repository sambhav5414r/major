<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class FooterRequest extends FormRequest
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
            'title'             => 'required|string|max:255',
            'description'       => 'nullable|string',
            'slug'              => 'required|string|max:255|unique:footers,slug,'. optional($this->footer)->id,
            'status'            => 'required|boolean',
            'link_url'          => 'nullable|array',
            'link_url.*'        => 'nullable|string|max:255',
            'link_title'        => 'nullable|array',
            'link_title.*'      => 'nullable|string|max:255',
            'link_class'        => 'nullable|array',
            'link_class.*'      => 'nullable|string',
        ];
    }
}
