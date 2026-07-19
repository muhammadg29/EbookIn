<?php

namespace App\Http\Requests\User;

use Illuminate\Foundation\Http\FormRequest;

class StoreDonationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'book_title'   => ['required', 'string', 'max:255'],
            'book_author'  => ['required', 'string', 'max:255'],
            'condition'    => ['required', 'in:new,very_good,good,fair'],
            'description'  => ['nullable', 'string', 'max:1000'],
            'images'       => ['required', 'array', 'min:1', 'max:3'],
            'images.*'     => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'book_title.required'  => 'Judul buku wajib diisi.',
            'book_author.required' => 'Nama pengarang wajib diisi.',
            'condition.required'   => 'Kondisi buku wajib dipilih.',
            'condition.in'         => 'Kondisi buku tidak valid.',
            'images.required'      => 'Minimal 1 foto buku wajib diupload.',
            'images.min'           => 'Minimal 1 foto buku wajib diupload.',
            'images.max'           => 'Maksimal 3 foto buku.',
            'images.*.image'       => 'File harus berupa gambar.',
            'images.*.mimes'       => 'Format gambar harus JPG, PNG, atau WebP.',
            'images.*.max'         => 'Ukuran setiap foto maksimal 2MB.',
        ];
    }
}
