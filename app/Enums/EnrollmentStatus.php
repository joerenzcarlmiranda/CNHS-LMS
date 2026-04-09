<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum EnrollmentStatus: string implements HasColor, HasIcon, HasLabel
{
    case PENDING = 'pending';
    case ENROLLED = 'enrolled';
    case COMPLETED = 'completed';
    case WITHDRAWN = 'withdrawn';
    case DROPPED = 'dropped';
    case CANCELLED = 'cancelled';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::ENROLLED => 'Enrolled',
            self::COMPLETED => 'Completed',
            self::WITHDRAWN => 'Withdrawn',
            self::DROPPED => 'Dropped',
            self::CANCELLED => 'Cancelled',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::PENDING => 'heroicon-o-clock',
            self::ENROLLED => 'heroicon-o-check-circle',
            self::COMPLETED => 'heroicon-o-academic-cap',
            self::WITHDRAWN => 'heroicon-o-arrow-left-circle',
            self::DROPPED => 'heroicon-o-x-circle',
            self::CANCELLED => 'heroicon-o-no-symbol',
        };
    }

    public function getColor(): string | array | null
    {
        return match ($this) {
            self::PENDING => 'warning',
            self::ENROLLED => 'success',
            self::COMPLETED => 'info',
            self::WITHDRAWN => 'gray',
            self::DROPPED => 'danger',
            self::CANCELLED => 'gray',
        };
    }

    public function isActive(): bool
    {
        return match ($this) {
            self::PENDING, self::ENROLLED => true,
            self::COMPLETED, self::WITHDRAWN, self::DROPPED, self::CANCELLED => false,
        };
    }

    /**
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $status): array => [$status->value => $status->getLabel() ?? $status->value])
            ->all();
    }
}
