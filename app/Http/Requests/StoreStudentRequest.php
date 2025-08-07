<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStudentRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'nis' => 'required|string|unique:students,nis|max:20',
            'enrollment_date' => 'required|date|before_or_equal:today',
            'class' => 'required|string|max:100',
            'guardian_name' => 'required|string|max:255',
            'guardian_phone' => 'nullable|string|max:20',
            'notes' => 'nullable|string|max:1000',
            'assigned_teacher_id' => 'nullable|exists:users,id',
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama santri wajib diisi.',
            'nis.required' => 'NIS (Nomor Induk Santri) wajib diisi.',
            'nis.unique' => 'NIS sudah terdaftar, gunakan NIS yang lain.',
            'enrollment_date.required' => 'Tanggal masuk wajib diisi.',
            'enrollment_date.before_or_equal' => 'Tanggal masuk tidak boleh lebih dari hari ini.',
            'class.required' => 'Kelas wajib diisi.',
            'guardian_name.required' => 'Nama wali santri wajib diisi.',
            'assigned_teacher_id.exists' => 'Guru yang dipilih tidak valid.',
        ];
    }
}