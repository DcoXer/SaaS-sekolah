<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSubjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasRole('operator');
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100', \Illuminate\Validation\Rule::unique('subjects')->ignore($this->route('subject'))],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama mapel wajib diisi.',
        ];
    }
}
