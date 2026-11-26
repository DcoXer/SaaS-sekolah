<?php

namespace App\Http\Requests;

use App\Models\AcademicYear;
use Illuminate\Foundation\Http\FormRequest;

class StoreAcademicYearRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->hasRole('operator');
    }

    public function rules(): array
    {
        $year = $this->route('academicYear');
        return [
            'name' => ['required', 'string', 'max:20', \Illuminate\Validation\Rule::unique('academic_years')->ignore($year?->id)],
            'end_date' => ['required', 'date', 'after:start_date'],
            'start_date' => ['bail', 'required', 'date', function ($attribute, $value, $fail) use ($year) {
                $end = $this->input('end_date');
                if ($end && AcademicYear::where('status', '!=', 'closed')
                    ->when($year, fn ($query) => $query->whereKeyNot($year->id))
                    ->where('start_date', '<=', $end)->where('end_date', '>=', $value)->exists()) {
                    $fail('Tanggal bertumpang tindih dengan tahun ajaran lain yang masih aktif atau diajukan.');
                }
            }],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'       => 'Nama tahun ajaran wajib diisi.',
            'name.unique'         => 'Tahun ajaran sudah ada.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'end_date.after'      => 'Tanggal selesai harus setelah tanggal mulai.',
        ];
    }
}