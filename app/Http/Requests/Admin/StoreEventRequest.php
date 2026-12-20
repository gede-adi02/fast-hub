<?php

namespace App\Http\Requests\Admin;

use App\Enums\EventStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $orkemasId = is_string($this->orkemas_id) ? trim($this->orkemas_id) : $this->orkemas_id;
        $description = is_string($this->description) ? trim($this->description) : $this->description;

        $this->merge([
            'orkemas_id' => ($orkemasId === '' || $orkemasId === null) ? null : $orkemasId,
            'title' => is_string($this->title) ? trim($this->title) : $this->title,
            'description' => ($description === '' || $description === null) ? null : $description,
            'location' => is_string($this->location) ? trim($this->location) : $this->location,
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'description' => ['nullable', 'string', 'max:10000'],
            'orkemas_id' => [
                'nullable',
                'integer',
                Rule::exists('orkemas', 'id')->where('is_active', true),
            ],
            'event_date' => ['required', 'date'],
            'location' => ['required', 'string', 'max:150'],
            'quota' => ['required', 'integer', 'min:1'],
            'status' => ['required', Rule::enum(EventStatus::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul event wajib diisi.',
            'title.max' => 'Judul maksimal 200 karakter.',
            'description.max' => 'Deskripsi maksimal 10.000 karakter.',
            'orkemas_id.exists' => 'Orkemas penyelenggara tidak ditemukan atau sedang nonaktif.',
            'event_date.required' => 'Tanggal dan waktu event wajib diisi.',
            'event_date.date' => 'Format tanggal event tidak valid.',
            'location.required' => 'Lokasi event wajib diisi.',
            'location.max' => 'Lokasi maksimal 150 karakter.',
            'quota.required' => 'Kuota peserta wajib diisi.',
            'quota.integer' => 'Kuota harus berupa bilangan bulat.',
            'quota.min' => 'Kuota event minimal 1 peserta.',
            'status.required' => 'Status event wajib dipilih.',
        ];
    }
}