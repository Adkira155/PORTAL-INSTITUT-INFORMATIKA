<?php

namespace App\Http\Requests;

use App\Models\StudentProject;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StudentProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $project = $this->route('project');
        $isUpdate = $project instanceof StudentProject;

        return [
            'title' => ['required', 'string', 'max:150'],
            'student_name' => ['required', 'string', 'max:100'],
            'student_nim' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9.\-]+$/'],
            'year' => ['required', 'integer', 'min:2000', 'max:'.now()->year],
            'description' => ['required', 'string', 'min:20'],
            'image' => [$isUpdate ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'repo_url' => ['nullable', 'url:http,https', 'max:255'],
            'demo_url' => ['nullable', 'url:http,https', 'max:255'],
            'tags' => ['required', 'array', 'min:1', 'max:5'],
            'tags.*' => ['integer', 'distinct', 'exists:tags,id'],
            'status' => ['required', 'string', Rule::in(['draft', 'published'])],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul wajib diisi.',
            'title.string' => 'Judul harus berupa teks.',
            'title.max' => 'Judul maksimal 150 karakter.',
            'student_name.required' => 'Nama mahasiswa wajib diisi.',
            'student_name.string' => 'Nama mahasiswa harus berupa teks.',
            'student_name.max' => 'Nama mahasiswa maksimal 100 karakter.',
            'student_nim.required' => 'NIM wajib diisi.',
            'student_nim.string' => 'NIM harus berupa teks.',
            'student_nim.max' => 'NIM maksimal 20 karakter.',
            'student_nim.regex' => 'NIM hanya boleh berisi huruf, angka, titik, dan strip.',
            'year.required' => 'Tahun wajib diisi.',
            'year.integer' => 'Tahun harus berupa bilangan bulat.',
            'year.min' => 'Tahun minimal 2000.',
            'year.max' => 'Tahun maksimal tahun berjalan ('.now()->year.').',
            'description.required' => 'Deskripsi wajib diisi.',
            'description.string' => 'Deskripsi harus berupa teks.',
            'description.min' => 'Deskripsi minimal 20 karakter.',
            'image.required' => 'Gambar proyek wajib diunggah.',
            'image.image' => 'Gambar harus berupa gambar yang valid.',
            'image.mimes' => 'Gambar harus berformat JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
            'image.uploaded' => 'Gambar gagal diunggah. Pastikan ukurannya tidak melebihi 2 MB.',
            'repo_url.url' => 'URL repositori harus berupa alamat http atau https yang valid.',
            'repo_url.max' => 'URL repositori maksimal 255 karakter.',
            'demo_url.url' => 'URL demo harus berupa alamat http atau https yang valid.',
            'demo_url.max' => 'URL demo maksimal 255 karakter.',
            'tags.required' => 'Pilih minimal 1 tag.',
            'tags.array' => 'Pilihan tag tidak valid.',
            'tags.min' => 'Pilih minimal 1 tag.',
            'tags.max' => 'Maksimal 5 tag.',
            'tags.*.integer' => 'Tag yang dipilih tidak valid.',
            'tags.*.distinct' => 'Tag tidak boleh duplikat.',
            'tags.*.exists' => 'Tag yang dipilih tidak ditemukan.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status harus Draft atau Terbit.',
        ];
    }
}
