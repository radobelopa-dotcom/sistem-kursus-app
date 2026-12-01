<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePembayaranRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jumlah_bayar'      => ['required', 'numeric', 'min:1'],
            'metode_pembayaran' => ['required', 'in:tunai,transfer'],
        ];
    }

    public function messages(): array
    {
        return [
            'jumlah_bayar.required'      => 'Jumlah bayar wajib diisi.',
            'jumlah_bayar.numeric'       => 'Jumlah bayar harus berupa angka.',
            'jumlah_bayar.min'           => 'Jumlah bayar minimal 1.',
            'metode_pembayaran.required' => 'Metode pembayaran wajib dipilih.',
            'metode_pembayaran.in'       => 'Metode pembayaran tidak valid.',
        ];
    }
}