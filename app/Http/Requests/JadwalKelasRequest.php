<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JadwalKelasRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kursus_id'     => ['required', 'exists:kursus,id'],
            'instruktur_id' => ['required', Rule::exists('users', 'id')->where('role', 'instruktur')],
            'nama_kelas'    => ['required', 'string', 'max:255'],
            'hari'          => ['required', 'string', 'max:50'],
            'jam_mulai'     => ['required', 'date_format:H:i'],
            'jam_selesai'   => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'kuota'         => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'kursus_id.required'     => 'Kursus wajib dipilih.',
            'kursus_id.exists'       => 'Kursus tidak ditemukan.',
            'instruktur_id.required' => 'Instruktur wajib dipilih.',
            'instruktur_id.exists'   => 'Instruktur tidak valid.',
            'nama_kelas.required'    => 'Nama kelas wajib diisi.',
            'hari.required'          => 'Hari wajib diisi.',
            'jam_mulai.required'     => 'Jam mulai wajib diisi.',
            'jam_mulai.date_format'  => 'Format jam mulai tidak valid.',
            'jam_selesai.required'   => 'Jam selesai wajib diisi.',
            'jam_selesai.after'      => 'Jam selesai harus setelah jam mulai.',
            'kuota.required'         => 'Kuota wajib diisi.',
            'kuota.integer'          => 'Kuota harus berupa angka.',
            'kuota.min'              => 'Kuota tidak boleh negatif.',
        ];
    }
}