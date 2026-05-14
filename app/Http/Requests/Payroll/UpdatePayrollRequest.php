<?php

namespace App\Http\Requests\Payroll;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdatePayrollRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'gaji_pokok' => 'sometimes|numeric|min:0',
            'tunjangan_makan' => 'sometimes|numeric|min:0',
            'tunjangan_transport' => 'sometimes|numeric|min:0',
            'tunjangan_kesehatan' => 'sometimes|numeric|min:0',
            'lembur' => 'sometimes|numeric|min:0',
            'lembur_jam' => 'sometimes|integer|min:0',
            'bonus' => 'sometimes|numeric|min:0',
            'potongan_bpjs' => 'sometimes|numeric|min:0',
            'potongan_pph' => 'sometimes|numeric|min:0',
            'potongan_lain' => 'sometimes|numeric|min:0',
            'notes' => 'nullable|string|max:1000',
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
