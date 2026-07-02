<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    /**
     * Tentukan apakah user berwenang membuat request ini.
     */
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->isPanitia();
    }

    /**
     * Aturan validasi untuk request ini.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_event'    => 'required|string|max:255',
            'kategori'      => 'required|string|max:100',
            'deskripsi'     => 'required|string',
            'tanggal_event' => 'required|date|after_or_equal:today',
            'lokasi'        => 'required|string|max:255',
            'harga_tiket'   => 'required|integer|min:0',
            'kuota_tiket'   => 'required|integer|min:1',
            'harga_tiket_vip' => 'nullable|integer|min:0',
            'kuota_tiket_vip' => 'nullable|integer|min:1',
            'poster_event'  => 'required|image|mimes:jpg,jpeg,png|max:2048',
            'addons'        => 'nullable|array',
            'addons.*.nama' => 'required_with:addons|string|max:255',
            'addons.*.harga'=> 'required_with:addons|integer|min:0',
        ];
    }

    /**
     * Pesan validasi dalam Bahasa Indonesia.
     */
    public function messages(): array
    {
        return [
            'nama_event.required'    => 'Nama event wajib diisi.',
            'kategori.required'      => 'Kategori wajib diisi.',
            'deskripsi.required'     => 'Deskripsi event wajib diisi.',
            'tanggal_event.required' => 'Tanggal event wajib diisi.',
            'tanggal_event.after_or_equal' => 'Tanggal event tidak boleh sebelum hari ini.',
            'lokasi.required'        => 'Lokasi event wajib diisi.',
            'harga_tiket.required'   => 'Harga tiket wajib diisi.',
            'harga_tiket.min'        => 'Harga tiket tidak boleh negatif.',
            'kuota_tiket.required'   => 'Kuota tiket wajib diisi.',
            'kuota_tiket.min'        => 'Kuota tiket minimal 1.',
            'harga_tiket_vip.min'    => 'Harga tiket VIP tidak boleh negatif.',
            'kuota_tiket_vip.min'    => 'Kuota tiket VIP minimal 1.',
            'poster_event.required'  => 'Poster event wajib diupload.',
            'poster_event.image'     => 'File harus berupa gambar.',
            'poster_event.mimes'     => 'Format poster hanya boleh JPG, JPEG, atau PNG.',
            'poster_event.max'       => 'Ukuran poster maksimal 2 MB.',
            'addons.*.nama.required_with' => 'Nama addon wajib diisi jika addon ditambahkan.',
            'addons.*.harga.required_with'=> 'Harga addon wajib diisi jika addon ditambahkan.',
            'addons.*.harga.min'     => 'Harga addon tidak boleh negatif.',
        ];
    }
}
