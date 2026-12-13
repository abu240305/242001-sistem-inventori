<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateStatusPermintaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'aksi' => ['required', 'in:verifikasi,setujui,tolak,selesai,ajukan_pengembalian,konfirmasi_pengembalian'],
            'catatan_verifikasi' => ['nullable', 'string', 'max:1000', 'required_if:aksi,tolak'],
            'catatan_pengembalian' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'catatan_verifikasi.required_if' => 'Alasan penolakan wajib diisi jika permintaan ditolak.',
        ];
    }
}
