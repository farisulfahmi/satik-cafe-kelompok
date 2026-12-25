<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreMenuCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100', 'unique:menu_categories,name'],
            'description' => ['nullable', 'string', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kategori menu wajib diisi.',
            'name.max' => 'Nama kategori menu maksimal 100 karakter.',
            'name.unique' => 'Nama kategori menu sudah terdaftar.',
            'description.max' => 'Deskripsi kategori maksimal 500 karakter.',
        ];
    }
}