<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum UserRole: string implements HasColor, HasIcon, HasLabel
{
    case ADMIN = 'admin';
    case REGISTRAR = 'registrar';
    case TEACHER = 'teacher';
    case STUDENT = 'student';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::ADMIN => 'School Administrator',
            self::REGISTRAR => 'Registrar',
            self::TEACHER => 'Teacher',
            self::STUDENT => 'Student',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::ADMIN => 'heroicon-o-shield-check',
            self::REGISTRAR => 'heroicon-o-clipboard-document-check',
            self::TEACHER => 'heroicon-o-academic-cap',
            self::STUDENT => 'heroicon-o-user',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::ADMIN => 'danger',
            self::REGISTRAR => 'warning',
            self::TEACHER => 'info',
            self::STUDENT => 'success',
        };
    }

    public function getDescription(): string
    {
        return match ($this) {
            self::ADMIN => 'Oversees the school platform, user access, and key settings.',
            self::REGISTRAR => 'Handles admissions, enrollment, and official student records.',
            self::TEACHER => 'Manages classes, activities, submissions, and learner progress.',
            self::STUDENT => 'Accesses classes, learning materials, and submitted work.',
        };
    }

    public function isStaff(): bool
    {
        return match ($this) {
            self::ADMIN, self::REGISTRAR, self::TEACHER => true,
            self::STUDENT => false,
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $role): array => [$role->value => $role->getLabel() ?? $role->value])
            ->all();
    }
}
