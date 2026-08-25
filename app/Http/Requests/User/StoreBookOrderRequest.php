<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'ebook_id'        => ['required', 'exists:ebooks,id'],
            'recipient_name'  => ['required', 'string', 'max:100'],
            'recipient_phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'address'         => ['required', 'string', 'max:500'],
            'city'            => ['required', 'string', 'max:100'],
            'province'        => ['required', 'string', 'max:100'],
            'postal_code'     => ['required', 'string', 'max:10', 'regex:/^[0-9]{5}$/'],
        ];
    }

    public function messages(): array
    {
        return [
            'ebook_id.required'        => 'Buku tidak ditemukan.',
            'ebook_id.exists'          => 'Buku tidak ditemukan.',
            'recipient_name.required'  => 'Nama penerima wajib diisi.',
            'recipient_phone.required' => 'Nomor WhatsApp wajib diisi.',
            'recipient_phone.regex'    => 'Format nomor WhatsApp tidak valid.',
            'address.required'         => 'Alamat lengkap wajib diisi.',
            'city.required'            => 'Kota wajib diisi.',
            'province.required'        => 'Provinsi wajib diisi.',
            'postal_code.required'     => 'Kode pos wajib diisi.',
            'postal_code.regex'        => 'Kode pos harus 5 digit angka.',
        ];
    }
}
