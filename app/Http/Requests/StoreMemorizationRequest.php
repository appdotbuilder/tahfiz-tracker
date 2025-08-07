<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\Surah;

class StoreMemorizationRequest extends FormRequest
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
            'student_id' => 'required|exists:students,id',
            'surah_id' => 'required|exists:surahs,id',
            'juz' => 'required|integer|between:1,30',
            'verse_start' => 'required|integer|min:1',
            'verse_end' => 'required|integer|min:1|gte:verse_start',
            'submission_date' => 'required|date|before_or_equal:today',
            'score' => 'required|integer|between:1,100',
            'notes' => 'nullable|string|max:1000',
            'is_murojaah' => 'boolean',
            'audio_file' => 'nullable|file|mimes:mp3,wav,m4a|max:10240', // 10MB max
        ];
    }

    /**
     * Configure the validator instance.
     *
     * @param  \Illuminate\Validation\Validator  $validator
     * @return void
     */
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->surah_id && $this->verse_end) {
                $surah = Surah::find($this->surah_id);
                if ($surah && $this->verse_end > $surah->total_verses) {
                    $validator->errors()->add('verse_end', 
                        "Ayat terakhir tidak boleh melebihi total ayat dalam surah ({$surah->total_verses}).");
                }
            }

            if ($this->juz && $this->surah_id) {
                $surah = Surah::find($this->surah_id);
                if ($surah && ($this->juz < $surah->juz_start || $this->juz > $surah->juz_end)) {
                    $validator->errors()->add('juz', 
                        "Juz {$this->juz} tidak sesuai dengan surah yang dipilih (Juz {$surah->juz_start}-{$surah->juz_end}).");
                }
            }
        });
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'student_id.required' => 'Santri wajib dipilih.',
            'student_id.exists' => 'Santri yang dipilih tidak valid.',
            'surah_id.required' => 'Surah wajib dipilih.',
            'surah_id.exists' => 'Surah yang dipilih tidak valid.',
            'juz.required' => 'Juz wajib diisi.',
            'juz.between' => 'Juz harus antara 1-30.',
            'verse_start.required' => 'Ayat mulai wajib diisi.',
            'verse_start.min' => 'Ayat mulai minimal 1.',
            'verse_end.required' => 'Ayat akhir wajib diisi.',
            'verse_end.gte' => 'Ayat akhir harus lebih besar atau sama dengan ayat mulai.',
            'submission_date.required' => 'Tanggal setoran wajib diisi.',
            'submission_date.before_or_equal' => 'Tanggal setoran tidak boleh lebih dari hari ini.',
            'score.required' => 'Nilai wajib diisi.',
            'score.between' => 'Nilai harus antara 1-100.',
            'audio_file.mimes' => 'File audio harus berformat MP3, WAV, atau M4A.',
            'audio_file.max' => 'File audio maksimal 10MB.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Auto-calculate grade based on score
        if ($this->score) {
            $grade = match (true) {
                $this->score >= 90 => 'sangat_baik',
                $this->score >= 70 => 'cukup',
                default => 'perlu_perbaikan'
            };
            
            $this->merge([
                'grade' => $grade,
                'examiner_id' => auth()->id(),
                'is_murojaah' => $this->boolean('is_murojaah'),
            ]);
        }
    }
}