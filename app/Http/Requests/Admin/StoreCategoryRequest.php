<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class StoreCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $name = is_string($this->name) ? trim($this->name) : $this->name;
        $rawSlug = is_string($this->slug) ? trim($this->slug) : '';

        $slug = $rawSlug !== ''
            ? Str::slug($rawSlug)
            : (is_string($name) ? Str::slug($name) : '');

        $this->merge([
            'name' => $name,
            'slug' => $slug,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['required', 'string', 'max:100', 'unique:categories,slug'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama kategori wajib diisi.',
            'name.max' => 'Nama kategori maksimal 100 karakter.',
            'slug.required' => 'Slug tidak valid. Gunakan huruf atau angka pada nama kategori atau isi slug secara manual.',
            'slug.max' => 'Slug maksimal 100 karakter.',
            'slug.unique' => 'Slug kategori sudah digunakan.',
        ];
    }
}