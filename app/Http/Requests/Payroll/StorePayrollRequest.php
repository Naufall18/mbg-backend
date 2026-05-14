<?php

namespace App\Http\Requests\Payroll;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StorePayrollRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'user_id' => 'required|exists:users,id',
            'periode' => 'required|string|regex:/^\d{4}-\d{2}$/',
            'gaji_pokok' => 'required|numeric|min:0',
            'tunjangan_makan' => 'nullable|numeric|min:0',
            'tunjangan_transport' => 'nullable|numeric|min:0',
            'tunjangan_kesehatan' => 'nullable|numeric|min:0',
            'lembur' => 'nullable|numeric|min:0',
            'lembur_jam' => 'nullable|integer|min:0',
            'bonus' => 'nullable|numeric|min:0',
            'potongan_bpjs' => 'nullable|numeric|min:0',
            'potongan_pph' => 'nullable|numeric|min:0',
            'potongan_lain' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'Anggota wajib dipilih.',
            'user_id.exists' => 'Anggota tidak ditemukan.',
            'periode.required' => 'Periode wajib diisi.',
            'periode.regex' => 'Format periode harus YYYY-MM (contoh: 2024-03).',
            'gaji_pokok.required' => 'Gaji pokok wajib diisi.',
        ];
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'success' => false,
            'message' => 'Validasi gagal.',
            'errors' => $validator->errors(),
        ], 422));
    }
}
