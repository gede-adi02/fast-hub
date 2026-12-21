<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateAdminRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $nim = is_string($this->nim) ? trim($this->nim) : $this->nim;
        $studyProgram = is_string($this->study_program) ? trim($this->study_program) : $this->study_program;

        $this->merge([
            'nim' => ($nim === '' || $nim === null) ? null : $nim,
            'full_name' => is_string($this->full_name) ? trim($this->full_name) : $this->full_name,
            'email' => is_string($this->email) ? strtolower(trim($this->email)) : $this->email,
            'study_program' => ($studyProgram === '' || $studyProgram === null) ? null : $studyProgram,
        ]);
    }

    public function rules(): array
    {
        $target = $this->route('admin');

        return [
            'nim' => ['nullable', 'string', 'max:20', Rule::unique('users', 'nim')->ignore($target->id)],
            'full_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:100', Rule::unique('users', 'email')->ignore($target->id)],
            'study_program' => ['nullable', 'string', 'max:100'],
            'password' => ['nullable', 'string', Password::defaults(), 'confirmed'],
            'is_active' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nim.max' => 'NIM maksimal 20 karakter.',
            'nim.unique' => 'NIM sudah dipakai akun lain.',
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'full_name.max' => 'Nama lengkap maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 100 karakter.',
            'email.unique' => 'Email sudah dipakai akun lain.',
            'study_program.max' => 'Program studi maksimal 100 karakter.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ];
    }
}