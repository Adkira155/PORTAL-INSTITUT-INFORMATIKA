<?php

namespace App\Http\Requests;

use App\Models\Tag;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;

class TagRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
        ]);
    }

    public function rules(): array
    {
        $tag = $this->route('tag');
        $tagId = $tag instanceof Tag ? $tag->getKey() : null;

        return [
            'name' => [
                'required',
                'string',
                'max:30',
                function (string $attribute, mixed $value, Closure $fail) use ($tagId): void {
                    if (! is_string($value)) {
                        return;
                    }

                    $duplicate = Tag::query()
                        ->whereRaw('LOWER(name) = ?', [Str::lower($value)])
                        ->when($tagId !== null, fn ($query) => $query->where('id', '!=', $tagId))
                        ->exists();

                    if ($duplicate) {
                        $fail('Nama tag sudah digunakan.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama tag wajib diisi.',
            'name.string' => 'Nama tag harus berupa teks.',
            'name.max' => 'Nama tag maksimal 30 karakter.',
            'name.unique' => 'Nama tag sudah digunakan.',
        ];
    }
}
