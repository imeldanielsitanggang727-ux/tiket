<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePurchaseRequest extends FormRequest
{
    /**
     * Tentukan apakah user berwenang membuat request ini.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isPeserta();
    }

    /**
     * Aturan validasi untuk request pembelian tiket.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'jumlah_tiket'           => 'required|integer|min:1|max:10',
            'tipe_tiket'             => 'required|string|in:Reguler,VIP',
            'opsi_tambahan'          => 'nullable|array',
            'opsi_tambahan.*'        => 'string|in:Kaos Event,Lanyard,Sticker Pack',
            'metode_pembayaran'      => 'required|string|in:Transfer Bank BCA,Transfer Bank Mandiri,GoPay,OVO,QRIS',
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'jumlah_tiket.required' => 'Jumlah tiket wajib diisi.',
            'jumlah_tiket.min'      => 'Jumlah tiket minimal 1.',
            'jumlah_tiket.max'      => 'Maksimal pembelian 10 tiket sekaligus.',
            'tipe_tiket.required'   => 'Tipe tiket wajib dipilih.',
            'tipe_tiket.in'         => 'Tipe tiket tidak valid.',
            'opsi_tambahan.array'   => 'Format opsi tambahan tidak valid.',
            'opsi_tambahan.*.in'    => 'Opsi tambahan tidak dikenali.',
            'metode_pembayaran.required' => 'Metode pembayaran wajib dipilih.',
            'metode_pembayaran.in'  => 'Metode pembayaran tidak valid.',
        ];
    }
}
