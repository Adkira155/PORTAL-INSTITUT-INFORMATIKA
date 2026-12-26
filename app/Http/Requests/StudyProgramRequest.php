<?php

namespace App\Http\Requests;

use App\Models\StudyProgram;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StudyProgramRequest extends FormRequest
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
        $program = $this->route('studyProgram');
        $programId = $program instanceof StudyProgram ? $program->getKey() : null;

        return [
            'name' => [
                'required',
                'string',
                'max:100',
                function (string $attribute, mixed $value, Closure $fail) use ($programId): void {
                    if (! is_string($value)) {
                        return;
                    }

                    $duplicate = StudyProgram::query()
                        ->whereRaw('LOWER(name) = ?', [Str::lower($value)])
                        ->when($programId !== null, fn ($query) => $query->where('id', '!=', $programId))
                        ->exists();

                    if ($duplicate) {
                        $fail('Nama program studi sudah digunakan.');
                    }
                },
            ],
            'level' => ['required', 'string', Rule::in(['D3', 'D4', 'S1', 'S2'])],
            'description' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama program studi wajib diisi.',
            'name.string' => 'Nama program studi harus berupa teks.',
            'name.max' => 'Nama program studi maksimal 100 karakter.',
            'name.unique' => 'Nama program studi sudah digunakan.',
            'level.required' => 'Jenjang wajib dipilih.',
            'level.in' => 'Jenjang harus D3, D4, S1, atau S2.',
            'description.required' => 'Deskripsi wajib diisi.',
            'description.string' => 'Deskripsi harus berupa teks.',
        ];
    }
}
