<?php

namespace App\Http\Requests\Transaction;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateTransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => 'sometimes|exists:categories,id',
            'type' => 'sometimes|in:pemasukan,pengeluaran',
            'amount' => 'sometimes|numeric|min:1',
            'description' => 'sometimes|string|max:1000',
            'foto_nota' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
            'transaction_date' => 'sometimes|date',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.exists' => 'Kategori tidak ditemukan.',
            'type.in' => 'Tipe harus pemasukan atau pengeluaran.',
            'amount.min' => 'Jumlah minimal Rp 1.',
            'foto_nota.image' => 'Foto nota harus berupa gambar.',
            'foto_nota.max' => 'Ukuran foto nota maksimal 5MB.',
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
