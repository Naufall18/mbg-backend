<?php

namespace App\Http\Requests\FundRequest;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreFundRequestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'jenis' => 'required|string|max:255',
            'amount' => 'required|numeric|min:1',
            'alasan' => 'required|string|max:2000',
            'tanggal_dibutuhkan' => 'required|date|after_or_equal:today',
            'lampiran' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'jenis.required' => 'Jenis pengajuan wajib diisi.',
            'amount.required' => 'Jumlah dana wajib diisi.',
            'amount.min' => 'Jumlah minimal Rp 1.',
            'alasan.required' => 'Alasan pengajuan wajib diisi.',
            'tanggal_dibutuhkan.required' => 'Tanggal dibutuhkan wajib diisi.',
            'tanggal_dibutuhkan.after_or_equal' => 'Tanggal tidak boleh di masa lalu.',
            'lampiran.max' => 'Ukuran lampiran maksimal 5MB.',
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
