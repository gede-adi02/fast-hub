<?php

namespace App\Http\Requests\Admin;

use App\Enums\OrkemasType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrkemasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $description = is_string($this->description) ? trim($this->description) : $this->description;
        $contactEmail = is_string($this->contact_email) ? strtolower(trim($this->contact_email)) : $this->contact_email;

        $this->merge([
            'name' => is_string($this->name) ? trim($this->name) : $this->name,
            'abbreviation' => is_string($this->abbreviation) ? trim($this->abbreviation) : $this->abbreviation,
            'description' => ($description === '' || $description === null) ? null : $description,
            'contact_email' => ($contactEmail === '' || $contactEmail === null) ? null : $contactEmail,
        ]);
    }

    public function rules(): array
    {
        $orkemas = $this->route('orkemas');

        return [
            'name' => ['required', 'string', 'max:100'],
            'abbreviation' => ['required', 'string', 'max:20', Rule::unique('orkemas', 'abbreviation')->ignore($orkemas->id)],
            'type' => ['required', Rule::enum(OrkemasType::class)],
            'description' => ['nullable', 'string', 'max:5000'],
            'contact_email' => ['nullable', 'string', 'email', 'max:100'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_logo' => ['nullable', 'boolean'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama Orkemas wajib diisi.',
            'name.max' => 'Nama Orkemas maksimal 100 karakter.',
            'abbreviation.required' => 'Singkatan wajib diisi.',
            'abbreviation.max' => 'Singkatan maksimal 20 karakter.',
            'abbreviation.unique' => 'Singkatan sudah digunakan Orkemas lain.',
            'type.required' => 'Jenis Orkemas wajib dipilih.',
            'contact_email.email' => 'Format email kontak tidak valid.',
            'contact_email.max' => 'Email kontak maksimal 100 karakter.',
            'logo.image' => 'File logo harus berupa gambar.',
            'logo.mimes' => 'Format logo harus JPG, JPEG, PNG, atau WebP.',
            'logo.max' => 'Ukuran file logo maksimal 2 MB.',
            'logo.uploaded' => 'Logo gagal diunggah. Ukuran file kemungkinan melebihi batas server. Gunakan file maksimal 2 MB atau naikkan upload_max_filesize di php.ini.',
        ];
    }
}