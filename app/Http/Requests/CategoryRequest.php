<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CategoryRequest extends FormRequest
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
     */
    public function rules(): array
    {
        $categoryId = $this->route('category') ? $this->route('category')->id ?? $this->route('category') : null;

        return [
            'name' => ['required', 'string', 'max:191', 'unique:categories,name' . ($categoryId ? ",$categoryId" : '')],
            'slug' => ['nullable', 'string', 'max:191', 'unique:categories,slug' . ($categoryId ? ",$categoryId" : '')],
            'description' => ['nullable', 'string'],
        ];
    }
}
