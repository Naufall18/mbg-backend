<?php

namespace App\Http\Requests\Member;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('id');

        return [
            'name' => 'sometimes|string|max:255',
            'email' => "sometimes|email|unique:users,email,{$userId}",
            'phone' => 'sometimes|nullable|string|max:20',
            'role' => 'sometimes|in:admin,kasir,anggota',
            'jabatan' => 'sometimes|nullable|string|max:255',
            'no_rekening' => 'sometimes|nullable|string|max:50',
            'bank_name' => 'sometimes|nullable|string|max:100',
            'status' => 'sometimes|in:aktif,nonaktif',
            'password' => 'sometimes|string|min:6',
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'Email sudah terdaftar.',
            'role.in' => 'Role harus admin, kasir, atau anggota.',
            'status.in' => 'Status harus aktif atau nonaktif.',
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
