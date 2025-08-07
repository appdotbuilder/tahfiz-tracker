<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * App\Models\Student
 *
 * @property int $id
 * @property string $name
 * @property string $nis
 * @property \Illuminate\Support\Carbon $enrollment_date
 * @property string $class
 * @property string $guardian_name
 * @property string|null $guardian_phone
 * @property string|null $notes
 * @property string $status
 * @property int|null $assigned_teacher_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \App\Models\User|null $assignedTeacher
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Memorization> $memorizations
 * @property-read int|null $memorizations_count
 * @property-read \App\Models\SubmissionSchedule|null $submissionSchedule
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Student newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Student newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Student query()
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereAssignedTeacherId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereClass($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereEnrollmentDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereGuardianName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereGuardianPhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereNis($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student active()
 * @method static \Database\Factories\StudentFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Student extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'nis',
        'enrollment_date',
        'class',
        'guardian_name',
        'guardian_phone',
        'notes',
        'status',
        'assigned_teacher_id',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'enrollment_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the assigned teacher for this student.
     */
    public function assignedTeacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_teacher_id');
    }

    /**
     * Get all memorizations for this student.
     */
    public function memorizations(): HasMany
    {
        return $this->hasMany(Memorization::class);
    }

    /**
     * Get the submission schedule for this student.
     */
    public function submissionSchedule(): HasOne
    {
        return $this->hasOne(SubmissionSchedule::class);
    }

    /**
     * Scope a query to only include active students.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Get the progress percentage for this student.
     *
     * @return float
     */
    public function getProgressPercentage(): float
    {
        $targetJuz = $this->submissionSchedule->total_target_juz ?? 30;
        $completedJuz = $this->memorizations()
            ->where('is_murojaah', false)
            ->distinct('juz')
            ->count('juz');
            
        return $targetJuz > 0 ? ($completedJuz / $targetJuz) * 100 : 0;
    }

    /**
     * Get the average memorization score for this student.
     *
     * @return float
     */
    public function getAverageScore(): float
    {
        return $this->memorizations()->avg('score') ?? 0;
    }
}