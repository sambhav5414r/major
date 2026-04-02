<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MenuRequest extends FormRequest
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
        if ($this->isMethod('post')) {
            return [
                'menus' => 'required|array|min:1',
                'menus.*.title' => 'required|string|max:255',
                'menus.*.sort_order' => 'required|integer',
                'menus.*.is_active' => 'required|boolean',
                'menus.*.class' => 'nullable|string',
                'menus.*.url' => 'required|string|max:255',
            ];
        }

        return [
            'title' => 'required|string|max:255',
            'sort_order' => 'required|integer',
            'is_active' => 'required|boolean',
            'class' => 'nullable|string',
            'url' => 'required|string|max:255',
        ];
    }
}
