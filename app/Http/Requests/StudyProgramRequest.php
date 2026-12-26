<?php

namespace App\Http\Requests;

use App\Models\StudyProgram;
use Illuminate\Foundation\Http\FormRequest;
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
                Rule::unique('study_programs', 'name')->ignore($programId),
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
