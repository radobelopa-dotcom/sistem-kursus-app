<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePendaftaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jadwal_kelas_id' => [
                'required',
                'exists:jadwal_kelas,id',
                Rule::unique('pendaftaran', 'jadwal_kelas_id')
                    ->where('user_id', $this->user()->id),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'jadwal_kelas_id.required' => 'Jadwal kelas wajib dipilih.',
            'jadwal_kelas_id.exists'   => 'Jadwal kelas tidak ditemukan.',
            'jadwal_kelas_id.unique'   => 'Anda sudah terdaftar di kelas ini.',
        ];
    }
}