<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEbookRequest extends FormRequest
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
            // File tidak wajib saat update — hanya ganti jika ada file baru
            'epub_file'    => ['nullable', 'file', 'mimes:epub', 'max:51200'],
            'cover_file'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'        => 'Judul ebook wajib diisi.',
            'author_id.required'    => 'Author wajib dipilih.',
            'publisher_id.required' => 'Penerbit wajib dipilih.',
            'category_id.required'  => 'Kategori wajib dipilih.',
            'epub_file.mimes'       => 'File harus berformat EPUB.',
            'epub_file.max'         => 'Ukuran file EPUB maksimal 50MB.',
            'cover_file.image'      => 'Cover harus berupa gambar.',
            'cover_file.max'        => 'Ukuran cover maksimal 2MB.',
        ];
    }
}
