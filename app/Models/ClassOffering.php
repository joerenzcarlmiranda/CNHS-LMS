<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class ClassOffering extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'school_year_id',
        'section_id',
        'subject_id',
        'teacher_id',
        'room',
        'schedule_summary',
        'is_active',
        'description',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (ClassOffering $classOffering): void {
            if (blank($classOffering->section_id)) {
                return;
            }

            $section = $classOffering->relationLoaded('section')
                ? $classOffering->section
                : Section::query()->find($classOffering->section_id);

            $classOffering->school_year_id = $section?->school_year_id;
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function schoolYear(): BelongsTo
    {
        return $this->belongsTo(SchoolYear::class);
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    public function students(): HasManyThrough
    {
        return $this->hasManyThrough(
            User::class,
            Enrollment::class,
            'section_id',
            'id',
            'section_id',
            'student_id',
        );
    }

    protected function displayName(): Attribute
    {
        return Attribute::get(function (): string {
            $subjectName = $this->subject?->name ?? 'Subject';
            $sectionName = $this->section?->name ?? 'Section';
            $schoolYearName = $this->schoolYear?->name;

            return collect([$subjectName, $sectionName, $schoolYearName])
                ->filter()
                ->implode(' - ');
        });
    }
}
