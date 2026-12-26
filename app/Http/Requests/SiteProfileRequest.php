<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SiteProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'hero_title' => ['required', 'string', 'max:150'],
            'hero_tagline' => ['required', 'string', 'max:255'],
            'welcome_name' => ['required', 'string', 'max:150'],
            'welcome_message' => ['required', 'string'],
            'vision' => ['required', 'string'],
            'mission' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'hero_title.required' => 'Judul hero wajib diisi.',
            'hero_title.string' => 'Judul hero harus berupa teks.',
            'hero_title.max' => 'Judul hero maksimal 150 karakter.',
            'hero_tagline.required' => 'Tagline hero wajib diisi.',
            'hero_tagline.string' => 'Tagline hero harus berupa teks.',
            'hero_tagline.max' => 'Tagline hero maksimal 255 karakter.',
            'welcome_name.required' => 'Nama penyambut wajib diisi.',
            'welcome_name.string' => 'Nama penyambut harus berupa teks.',
            'welcome_name.max' => 'Nama penyambut maksimal 150 karakter.',
            'welcome_message.required' => 'Pesan sambutan wajib diisi.',
            'welcome_message.string' => 'Pesan sambutan harus berupa teks.',
            'vision.required' => 'Visi wajib diisi.',
            'vision.string' => 'Visi harus berupa teks.',
            'mission.required' => 'Misi wajib diisi.',
            'mission.string' => 'Misi harus berupa teks.',
        ];
    }
}
