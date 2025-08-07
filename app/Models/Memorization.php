<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\Memorization
 *
 * @property int $id
 * @property int $student_id
 * @property int $surah_id
 * @property int $juz
 * @property int $verse_start
 * @property int $verse_end
 * @property \Illuminate\Support\Carbon $submission_date
 * @property int $score
 * @property string $grade
 * @property int $examiner_id
 * @property string|null $notes
 * @property bool $is_murojaah
 * @property string|null $audio_file
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \App\Models\Student $student
 * @property-read \App\Models\Surah $surah
 * @property-read \App\Models\User $examiner
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Memorization newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Memorization newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Memorization query()
 * @method static \Illuminate\Database\Eloquent\Builder|Memorization whereAudioFile($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Memorization whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Memorization whereExaminerId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Memorization whereGrade($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Memorization whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Memorization whereIsMurojaah($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Memorization whereJuz($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Memorization whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Memorization whereScore($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Memorization whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Memorization whereSubmissionDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Memorization whereSurahId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Memorization whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Memorization whereVerseEnd($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Memorization whereVerseStart($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Memorization murojaah()
 * @method static \Illuminate\Database\Eloquent\Builder|Memorization newMemorization()
 * @method static \Database\Factories\MemorizationFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Memorization extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'student_id',
        'surah_id',
        'juz',
        'verse_start',
        'verse_end',
        'submission_date',
        'score',
        'grade',
        'examiner_id',
        'notes',
        'is_murojaah',
        'audio_file',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'submission_date' => 'date',
        'score' => 'integer',
        'is_murojaah' => 'boolean',
        'juz' => 'integer',
        'verse_start' => 'integer',
        'verse_end' => 'integer',
        'student_id' => 'integer',
        'surah_id' => 'integer',
        'examiner_id' => 'integer',
    ];

    /**
     * Get the student that owns this memorization.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Get the surah for this memorization.
     */
    public function surah(): BelongsTo
    {
        return $this->belongsTo(Surah::class);
    }

    /**
     * Get the examiner (teacher) for this memorization.
     */
    public function examiner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'examiner_id');
    }

    /**
     * Scope a query to only include murojaah (revision) records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeMurojaah($query)
    {
        return $query->where('is_murojaah', true);
    }

    /**
     * Scope a query to only include new memorization records.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeNewMemorization($query)
    {
        return $query->where('is_murojaah', false);
    }

    /**
     * Get the grade description based on score.
     *
     * @return string
     */
    public function getGradeDescriptionAttribute(): string
    {
        return match ($this->grade) {
            'sangat_baik' => 'Sangat Baik (90-100)',
            'cukup' => 'Cukup (70-89)',
            'perlu_perbaikan' => 'Perlu Perbaikan (<70)',
            default => 'Unknown'
        };
    }

    /**
     * Get the verse range as a string.
     *
     * @return string
     */
    public function getVerseRangeAttribute(): string
    {
        return $this->verse_start === $this->verse_end 
            ? "Ayat {$this->verse_start}"
            : "Ayat {$this->verse_start}-{$this->verse_end}";
    }
}