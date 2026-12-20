<?php

namespace App\Http\Requests\Admin;

use App\Enums\MemberStatus;
use App\Enums\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrkemasMemberRequest extends FormRequest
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

        return [
            'user_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')
                    ->where('role', Role::USER->value)
                    ->where('is_active', true),
                Rule::unique('orkemas_members', 'user_id')
                    ->where(fn ($query) => $query
                        ->where('orkemas_id', $orkemas->id)
                        ->where('period_year', (string) $this->period_year)),
            ],
            'position' => ['required', 'string', 'max:100'],
            'period_year' => ['required', 'string', 'max:20'],
            'status' => ['required', Rule::enum(MemberStatus::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Mahasiswa wajib dipilih.',
            'user_id.exists' => 'Akun mahasiswa tidak ditemukan, nonaktif, atau bukan ber-role User.',
            'user_id.unique' => 'Mahasiswa tersebut sudah terdaftar sebagai pengurus pada Orkemas dan periode ini.',
            'position.required' => 'Jabatan wajib diisi.',
            'position.max' => 'Jabatan maksimal 100 karakter.',
            'period_year.required' => 'Periode kepengurusan wajib diisi.',
            'period_year.max' => 'Periode maksimal 20 karakter.',
            'status.required' => 'Status anggota wajib dipilih.',
        ];
    }
}