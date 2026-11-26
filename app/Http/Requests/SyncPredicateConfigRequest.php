<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SyncPredicateConfigRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasRole('operator');
    }

    public function rules(): array
    {
        return [
            'configs'              => ['required', 'array', 'min:1'],
            'configs.*.min_score'  => ['required', 'integer', 'min:0', 'max:100'],
            'configs.*.max_score'  => ['required', 'integer', 'min:0', 'max:100'],
            'configs.*.predicate'  => ['required', 'string', 'max:5'],
        ];
    }

    public function after(): array
    {
        return [function (\Illuminate\Validation\Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }
            $next = 0;
            foreach (collect($this->input('configs'))->sortBy('min_score') as $range) {
                if ((int) $range['min_score'] !== $next || $range['max_score'] < $range['min_score']) {
                    $validator->errors()->add('configs', 'Rentang predikat harus berurutan tanpa celah atau tumpang tindih.');
                    return;
                }
                $next = (int) $range['max_score'] + 1;
            }
            if ($next !== 101) {
                $validator->errors()->add('configs', 'Rentang predikat harus mencakup nilai 0 sampai 100.');
            }
        }];
    }

    public function messages(): array
    {
        return [
            'configs.required'             => 'Konfigurasi predikat wajib diisi.',
            'configs.*.min_score.required' => 'Nilai minimum wajib diisi.',
            'configs.*.max_score.required' => 'Nilai maksimum wajib diisi.',
            'configs.*.predicate.required' => 'Predikat wajib diisi.',
        ];
    }
}