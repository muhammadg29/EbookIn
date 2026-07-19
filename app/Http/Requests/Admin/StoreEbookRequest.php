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
            'epub_file'    => ['required', 'file', 'mimes:epub', 'max:51200'], // max 50MB
            'cover_file'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'], // max 2MB
        ];
    }

    public function messages(): array
    {
        return [
            'title.required'        => 'Judul ebook wajib diisi.',
            'author_id.required'    => 'Author wajib dipilih.',
            'author_id.exists'      => 'Author tidak valid.',
            'publisher_id.required' => 'Penerbit wajib dipilih.',
            'publisher_id.exists'   => 'Penerbit tidak valid.',
            'category_id.required'  => 'Kategori wajib dipilih.',
            'category_id.exists'    => 'Kategori tidak valid.',
            'epub_file.required'    => 'File EPUB wajib diupload.',
            'epub_file.mimes'       => 'File harus berformat EPUB.',
            'epub_file.max'         => 'Ukuran file EPUB maksimal 50MB.',
            'cover_file.image'      => 'Cover harus berupa gambar.',
            'cover_file.max'        => 'Ukuran cover maksimal 2MB.',
        ];
    }
}
