<?php

namespace App\Http\Requests\Admin;

use App\Models\Tiket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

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
            'harga'    => $this->filled('harga') ? preg_replace('/\D/', '', (string) $this->input('harga')) : null,
            'kuota'    => $this->filled('kuota') ? preg_replace('/\D/', '', (string) $this->input('kuota')) : null,
            'event_id' => $this->filled('event_id') ? $this->input('event_id') : null,
            'status'   => $this->boolean('status'),
        ]);
    }

    public function rules(): array
    {
        return [
            'nama_tiket' => ['required', 'string', 'max:255'],
            'kategori'   => ['required', Rule::in(Tiket::KATEGORI)],
            // Tiket show wajib punya event: halaman pemesanan (/pesan) memakai event ini
            // untuk menampilkan pilihan jadwal sesi pertunjukan.
            'event_id'   => ['nullable', 'required_if:kategori,Show', 'integer', Rule::exists('event', 'id')],
            'harga'      => ['required', 'integer', 'min:0', 'max:100000000'],
            'kuota'      => ['required', 'integer', 'min:0', 'max:1000000'],
            'deskripsi'  => ['nullable', 'string', 'max:1000'],
            'status'     => ['boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'nama_tiket.required' => 'Nama tiket wajib diisi.',
            'nama_tiket.max'      => 'Nama tiket maksimal 255 karakter.',
            'kategori.required'   => 'Kategori wajib dipilih.',
            'kategori.in'         => 'Kategori tidak dikenal.',
            'event_id.exists'     => 'Event tidak ditemukan.',
            'event_id.required_if' => 'Tiket kategori Show wajib memilih event, supaya pengunjung bisa memilih sesi saat memesan.',
            'harga.required'      => 'Harga tiket wajib diisi.',
            'harga.integer'       => 'Harga tiket harus berupa angka.',
            'kuota.required'      => 'Kuota wajib diisi.',
            'kuota.integer'       => 'Kuota harus berupa angka.',
        ];
    }
}
