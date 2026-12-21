<?php

namespace App\Http\Requests\Admin;

use App\Enums\AnnouncementStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $orkemasId = is_string($this->orkemas_id) ? trim($this->orkemas_id) : $this->orkemas_id;

        $this->merge([
            'orkemas_id' => ($orkemasId === '' || $orkemasId === null) ? null : $orkemasId,
            'title' => is_string($this->title) ? trim($this->title) : $this->title,
            'content' => is_string($this->content) ? trim($this->content) : $this->content,
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:200'],
            'content' => ['required', 'string', 'max:20000'],
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'orkemas_id' => [
                'nullable',
                'integer',
                Rule::exists('orkemas', 'id')->where('is_active', true),
            ],
            'status' => [
                'required',
                Rule::in([
                    AnnouncementStatus::DRAFT->value,
                    AnnouncementStatus::PUBLISHED->value,
                ]),
            ],
            'attachment' => ['nullable', 'file', 'mimes:pdf,doc,docx,jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'title.max' => 'Judul maksimal 200 karakter.',
            'content.required' => 'Isi pengumuman wajib diisi.',
            'content.max' => 'Isi pengumuman maksimal 20.000 karakter.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori yang dipilih tidak ditemukan.',
            'orkemas_id.exists' => 'Orkemas yang dipilih tidak ditemukan atau sedang nonaktif.',
            'status.required' => 'Status awal wajib dipilih.',
            'status.in' => 'Status awal hanya boleh Draf atau Dipublikasikan.',
            'attachment.file' => 'Lampiran harus berupa file yang valid.',
            'attachment.mimes' => 'Format lampiran harus PDF, DOC, DOCX, JPG, JPEG, PNG, atau WebP.',
            'attachment.max' => 'Ukuran file lampiran maksimal 5 MB.',
            'attachment.uploaded' => 'Lampiran gagal diunggah. Ukuran file kemungkinan melebihi batas server. Gunakan file maksimal 5 MB atau naikkan upload_max_filesize di php.ini.',
        ];
    }
}