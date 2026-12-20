<?php

namespace App\Http\Requests\Admin;

use App\Enums\MemberStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateOrkemasMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'position' => is_string($this->position) ? trim($this->position) : $this->position,
            'period_year' => is_string($this->period_year) ? trim($this->period_year) : $this->period_year,
        ]);
    }

    public function rules(): array
    {
        $orkemas = $this->route('orkemas');
        $member = $this->route('member');

        return [
            'position' => ['required', 'string', 'max:100'],
            'period_year' => [
                'required',
                'string',
                'max:20',
                Rule::unique('orkemas_members', 'period_year')
                    ->where(fn ($query) => $query
                        ->where('orkemas_id', $orkemas->id)
                        ->where('user_id', $member->user_id))
                    ->ignore($member->id),
            ],
            'status' => ['required', Rule::enum(MemberStatus::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'position.required' => 'Jabatan wajib diisi.',
            'position.max' => 'Jabatan maksimal 100 karakter.',
            'period_year.required' => 'Periode kepengurusan wajib diisi.',
            'period_year.max' => 'Periode maksimal 20 karakter.',
            'period_year.unique' => 'Mahasiswa tersebut sudah memiliki data kepengurusan lain pada periode ini.',
            'status.required' => 'Status anggota wajib dipilih.',
        ];
    }
}