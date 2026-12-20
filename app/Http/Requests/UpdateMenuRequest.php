<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateMenuRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $menu = $this->route('menu');
        $menuId = is_object($menu) ? $menu->id : $menu;

        return [
            'menu_category_id' => ['required', 'exists:menu_categories,id'],
            'name' => [
                'required',
                'string',
                'max:120',
                Rule::unique('menus', 'name')->ignore($menuId),
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'harga' => ['required', 'integer', 'min:1000'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_best_seller' => ['nullable', 'boolean'],
            'is_available' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'menu_category_id.required' => 'Kategori menu wajib dipilih.',
            'menu_category_id.exists' => 'Kategori menu yang dipilih tidak valid.',
            'name.required' => 'Nama menu wajib diisi.',
            'name.max' => 'Nama menu maksimal 120 karakter.',
            'name.unique' => 'Nama menu sudah digunakan menu lain.',
            'description.max' => 'Deskripsi menu maksimal 500 karakter.',
            'harga.required' => 'Harga menu wajib diisi.',
            'harga.integer' => 'Harga menu harus berupa angka bulat.',
            'harga.min' => 'Harga menu minimal Rp 1.000.',
            'foto.image' => 'File foto menu harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ];
    }
}