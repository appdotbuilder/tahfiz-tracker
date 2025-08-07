<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * App\Models\Surah
 *
 * @property int $id
 * @property int $number
 * @property string $name_arabic
 * @property string $name_latin
 * @property string $name_english
 * @property int $total_verses
 * @property int $juz_start
 * @property int $juz_end
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * 
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Memorization> $memorizations
 * @property-read int|null $memorizations_count
 * 
 * @method static \Illuminate\Database\Eloquent\Builder|Surah newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Surah newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Surah query()
 * @method static \Illuminate\Database\Eloquent\Builder|Surah whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Surah whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Surah whereJuzEnd($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Surah whereJuzStart($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Surah whereNameArabic($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Surah whereNameEnglish($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Surah whereNameLatin($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Surah whereNumber($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Surah whereTotalVerses($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Surah whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Surah byJuz($juz)
 * @method static \Database\Factories\SurahFactory factory($count = null, $state = [])
 * 
 * @mixin \Eloquent
 */
class Surah extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'number',
        'name_arabic',
        'name_latin',
        'name_english',
        'total_verses',
        'juz_start',
        'juz_end',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'number' => 'integer',
        'total_verses' => 'integer',
        'juz_start' => 'integer',
        'juz_end' => 'integer',
    ];

    /**
     * Get all memorizations for this surah.
     */
    public function memorizations(): HasMany
    {
        return $this->hasMany(Memorization::class);
    }

    /**
     * Scope a query to get surahs by juz.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  int  $juz
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeByJuz($query, $juz)
    {
        return $query->where('juz_start', '<=', $juz)
                    ->where('juz_end', '>=', $juz);
    }

    /**
     * Get the full display name of the surah.
     *
     * @return string
     */
    public function getFullNameAttribute(): string
    {
        return "{$this->number}. {$this->name_latin} ({$this->name_arabic})";
    }
}