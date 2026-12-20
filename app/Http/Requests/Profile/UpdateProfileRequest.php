<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isActive();
    }

    protected function prepareForValidation(): void
    {
        $user = $this->user();
        $studyProgram = is_string($this->study_program) ? trim($this->study_program) : $this->study_program;

        $this->merge([
            'full_name' => is_string($this->full_name) ? trim($this->full_name) : $this->full_name,
            'email' => is_string($this->email) ? strtolower(trim($this->email)) : $this->email,
            'study_program' => $user?->isAdmin() && ($studyProgram === '' || $studyProgram === null)
                ? null
                : $studyProgram,
        ]);
    }

    public function rules(): array
    {
        $user = $this->user();

        return [
            'full_name' => ['required', 'string', 'max:100'],
            'email' => [
                'required',
                'string',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'study_program' => [
                $user->isUser() ? 'required' : 'nullable',
                'string',
                'max:100',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'full_name.max' => 'Nama lengkap maksimal 100 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 100 karakter.',
            'email.unique' => 'Email sudah digunakan oleh akun lain.',
            'study_program.required' => 'Program studi wajib diisi.',
            'study_program.max' => 'Program studi maksimal 100 karakter.',
        ];
    }
}