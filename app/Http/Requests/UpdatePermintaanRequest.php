<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePermintaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        $permintaan = $this->route('permintaan');

        return $permintaan !== null && ($this->user()?->can('update', $permintaan) ?? false);
    }

    public function rules(): array
    {
        return [
            'tanggal_permintaan' => ['required', 'date'],
            'keperluan' => ['required', 'string', 'max:1000'],
            'berkas_pendukung' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.barang_id' => ['required', 'integer', 'distinct', 'exists:barangs,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Minimal pilih satu barang yang diminta.',
            'items.*.barang_id.distinct' => 'Barang yang sama tidak boleh dipilih dua kali dalam satu pengajuan.',
            'items.*.jumlah.min' => 'Jumlah barang minimal 1.',
        ];
    }
}
