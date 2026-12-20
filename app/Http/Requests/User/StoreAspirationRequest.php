<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAspirationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isUser();
    }

    protected function prepareForValidation(): void
    {
        $orkemasId = $this->orkemas_id;
        if (is_string($orkemasId)) {
            $orkemasId = trim($orkemasId) === '' ? null : trim($orkemasId);
        }

        $this->merge([
            'orkemas_id' => $orkemasId,
            'subject' => is_string($this->subject) ? trim($this->subject) : $this->subject,
            'message' => is_string($this->message) ? trim($this->message) : $this->message,
        ]);
    }

    public function rules(): array
    {
        return [
            'orkemas_id' => [
                'nullable',
                'integer',
                Rule::exists('orkemas', 'id')->where('is_active', true),
            ],
            'subject' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
        ];
    }

    public function messages(): array
    {
        return [
            'orkemas_id.integer' => 'Tujuan Orkemas tidak valid.',
            'orkemas_id.exists' => 'Orkemas tujuan tidak ditemukan atau sedang nonaktif.',
            'subject.required' => 'Subjek aspirasi wajib diisi.',
            'subject.max' => 'Subjek maksimal 150 karakter.',
            'message.required' => 'Pesan aspirasi wajib diisi.',
            'message.max' => 'Pesan maksimal 5.000 karakter.',
        ];
    }
}