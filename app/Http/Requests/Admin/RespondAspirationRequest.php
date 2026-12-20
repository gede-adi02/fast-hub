<?php

namespace App\Http\Requests\Admin;

use App\Enums\AspirationStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RespondAspirationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $response = is_string($this->admin_response) ? trim($this->admin_response) : $this->admin_response;

        $this->merge([
            'admin_response' => ($response === '' || $response === null) ? null : $response,
        ]);
    }

    public function rules(): array
    {
        return [
            'status' => [
                'required',
                Rule::in([
                    AspirationStatus::IN_REVIEW->value,
                    AspirationStatus::RESOLVED->value,
                ]),
            ],
            'admin_response' => [
                Rule::requiredIf(fn () => $this->input('status') === AspirationStatus::RESOLVED->value),
                'nullable',
                'string',
                'max:5000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Status baru wajib dipilih.',
            'status.in' => 'Status tanggapan hanya boleh Sedang Ditinjau atau Selesai.',
            'admin_response.required' => 'Tanggapan Admin wajib diisi ketika status diubah menjadi Selesai.',
            'admin_response.max' => 'Tanggapan maksimal 5.000 karakter.',
        ];
    }
}