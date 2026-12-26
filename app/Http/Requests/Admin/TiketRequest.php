<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class TiketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::guard('admin')->check();
    }

    /**
     * Harga dikirim bisa berformat "25.000" → ubah jadi angka dulu.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'harga'  => $this->filled('harga') ? preg_replace('/\D/', '', (string) $this->input('harga')) : null,
            'status' => $this->boolean('status'),
        ]);
    }

    public function rules(): array
    {
        return [
            'nama_tiket' => ['required', 'string', 'max:255'],
            'harga'      => ['required', 'integer', 'min:0', 'max:100000000'],
            'deskripsi'  => ['nullable', 'string', 'max:1000'],
            'status'     => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_tiket.required' => 'Nama tiket wajib diisi.',
            'nama_tiket.max'      => 'Nama tiket maksimal 255 karakter.',
            'harga.required'      => 'Harga tiket wajib diisi.',
            'harga.integer'       => 'Harga tiket harus berupa angka.',
        ];
    }
}
