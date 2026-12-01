<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class KursusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nama_kursus'        => ['required', 'string', 'max:255'],
            'kategori_kursus_id' => ['nullable', 'exists:kategori_kursus,id'],
            'deskripsi'          => ['nullable', 'string'],
            'harga'              => ['required', 'numeric', 'min:0'],
            'durasi_minggu'      => ['required', 'integer', 'min:1'],
            'status'             => ['required', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_kursus.required'        => 'Nama kursus wajib diisi.',
            'kategori_kursus_id.exists'   => 'Kategori tidak ditemukan.',
            'harga.required'              => 'Harga wajib diisi.',
            'harga.numeric'               => 'Harga harus berupa angka.',
            'harga.min'                   => 'Harga tidak boleh negatif.',
            'durasi_minggu.required'      => 'Durasi wajib diisi.',
            'durasi_minggu.integer'       => 'Durasi harus berupa angka bulat.',
            'durasi_minggu.min'           => 'Durasi minimal 1 minggu.',
            'status.required'             => 'Status wajib dipilih.',
        ];
    }
}