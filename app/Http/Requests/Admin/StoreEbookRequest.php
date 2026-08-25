<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreEbookRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title'        => ['required', 'string', 'max:255'],
            'author_id'    => ['required', 'exists:authors,id'],
            'publisher_id' => ['required', 'exists:publishers,id'],
            'category_id'  => ['required', 'exists:categories,id'],
            'description'  => ['nullable', 'string', 'max:2000'],

            // Availability — wajib dipilih
            'availability' => ['required', 'in:digital_only,physical_only,both'],

            // File EPUB — tidak wajib jika physical_only
            'epub_file'    => ['required_unless:availability,physical_only', 'nullable', 'file', 'mimes:epub', 'max:51200'],
            'cover_file'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],

            // Field fisik — wajib jika ada versi fisik
            'physical_price'  => ['required_unless:availability,digital_only', 'nullable', 'integer', 'min:1'],
            'physical_stock'  => ['required_unless:availability,digital_only', 'nullable', 'integer', 'min:0'],
            'physical_weight' => ['required_unless:availability,digital_only', 'nullable', 'integer', 'min:1'],
            'isbn'            => ['nullable', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'               => 'Judul ebook wajib diisi.',
            'author_id.required'           => 'Author wajib dipilih.',
            'author_id.exists'             => 'Author tidak valid.',
            'publisher_id.required'        => 'Penerbit wajib dipilih.',
            'publisher_id.exists'          => 'Penerbit tidak valid.',
            'category_id.required'         => 'Kategori wajib dipilih.',
            'category_id.exists'           => 'Kategori tidak valid.',
            'availability.required'        => 'Ketersediaan buku wajib dipilih.',
            'availability.in'              => 'Pilihan ketersediaan tidak valid.',
            'epub_file.required_unless'    => 'File EPUB wajib diupload untuk buku digital.',
            'epub_file.mimes'              => 'File harus berformat EPUB.',
            'epub_file.max'               => 'Ukuran file EPUB maksimal 50MB.',
            'cover_file.image'             => 'Cover harus berupa gambar.',
            'cover_file.max'              => 'Ukuran cover maksimal 2MB.',
            'physical_price.required_unless'  => 'Harga fisik wajib diisi untuk buku fisik.',
            'physical_price.min'              => 'Harga fisik minimal Rp 1.',
            'physical_stock.required_unless'  => 'Stok wajib diisi untuk buku fisik.',
            'physical_stock.min'              => 'Stok tidak boleh negatif.',
            'physical_weight.required_unless' => 'Berat wajib diisi untuk buku fisik.',
            'physical_weight.min'             => 'Berat minimal 1 gram.',
        ];
    }
}
