<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class NewsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],
            'excerpt' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'min:20'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'string', Rule::in(['draft', 'published'])],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul wajib diisi.',
            'title.string' => 'Judul harus berupa teks.',
            'title.max' => 'Judul maksimal 150 karakter.',
            'excerpt.required' => 'Ringkasan wajib diisi.',
            'excerpt.string' => 'Ringkasan harus berupa teks.',
            'excerpt.max' => 'Ringkasan maksimal 255 karakter.',
            'content.required' => 'Isi berita wajib diisi.',
            'content.string' => 'Isi berita harus berupa teks.',
            'content.min' => 'Isi berita minimal 20 karakter.',
            'image.image' => 'Gambar harus berupa gambar yang valid.',
            'image.mimes' => 'Gambar harus berformat JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'image.uploaded' => 'Gambar gagal diunggah. Pastikan ukurannya tidak melebihi 2 MB.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus Draft atau Terbit.',
        ];
    }
}
