<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * App\Models\SubmissionSchedule
 *
 * @property int $id
 * @property int $student_id
 * @property string $frequency
 * @property string|null $days_of_week
 * @property string $time
 * @property int $target_verses_per_session
 * @property int $total_target_juz
 * @property bool $is_active
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \App\Models\Student $student
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|SubmissionSchedule newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SubmissionSchedule newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|SubmissionSchedule query()
 * @method static \Illuminate\Database\Eloquent\Builder|SubmissionSchedule whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubmissionSchedule whereDaysOfWeek($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubmissionSchedule whereFrequency($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubmissionSchedule whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubmissionSchedule whereIsActive($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubmissionSchedule whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubmissionSchedule whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubmissionSchedule whereTargetVersesPerSession($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubmissionSchedule whereTime($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubmissionSchedule whereTotalTargetJuz($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubmissionSchedule whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|SubmissionSchedule active()
 * @method static \Database\Factories\SubmissionScheduleFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class SubmissionSchedule extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'student_id',
        'frequency',
        'days_of_week',
        'time',
        'target_verses_per_session',
        'total_target_juz',
        'is_active',
        'notes',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'is_active' => 'boolean',
        'target_verses_per_session' => 'integer',
        'total_target_juz' => 'integer',
        'student_id' => 'integer',
        'time' => 'datetime:H:i',
    ];

    /**
     * Get the student that owns this schedule.
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * Scope a query to only include active schedules.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Get the days of week as an array.
     *
     * @return array
     */
    public function getDaysOfWeekArrayAttribute(): array
    {
        return $this->days_of_week ? json_decode($this->days_of_week, true) : [];
    }

    /**
     * Set the days of week from an array.
     *
     * @param  array  $value
     * @return void
     */
    public function setDaysOfWeekArrayAttribute(array $value): void
    {
        $this->days_of_week = json_encode($value);
    }

    /**
     * Get a human-readable frequency description.
     *
     * @return string
     */
    public function getFrequencyDescriptionAttribute(): string
    {
        if ($this->frequency === 'daily') {
            return 'Setiap Hari';
        }

        $days = $this->getDaysOfWeekArrayAttribute();
        if (empty($days)) {
            return 'Mingguan';
        }

        $dayNames = [
            1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis',
            5 => 'Jumat', 6 => 'Sabtu', 7 => 'Minggu'
        ];

        $selectedDays = array_map(fn($day) => $dayNames[$day] ?? $day, $days);
        return 'Setiap ' . implode(', ', $selectedDays);
    }
}