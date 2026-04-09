<?php

namespace App\Filament\Resources\Teachers\Schemas;

use App\Enums\UserRole;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class TeacherForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Account')
                    ->description('Login credentials for the teacher account.')
                    ->schema([
                        Hidden::make('role')
                            ->default(UserRole::TEACHER->value),
                        FileUpload::make('avatar')
                            ->label('Photo')
                            ->avatar()
                            ->imageEditor()
                            ->circleCropper()
                            ->disk('public')
                            ->directory('avatars/teachers')
                            ->visibility('public')
                            ->columnSpanFull(),
                        Hidden::make('name')
                            ->dehydrateStateUsing(fn (Get $get): string => static::buildFullName(
                                $get('teacherProfile.first_name'),
                                $get('teacherProfile.middle_name'),
                                $get('teacherProfile.last_name'),
                                $get('teacherProfile.name_suffix'),
                            )),
                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->columnSpanFull(),
                        TextInput::make('password')
                            ->password()
                            ->revealable()
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->rule(Password::default())
                            ->same('password_confirmation')
                            ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                            ->dehydrated(fn (?string $state): bool => filled($state)),
                        TextInput::make('password_confirmation')
                            ->label('Confirm password')
                            ->password()
                            ->revealable()
                            ->dehydrated(false)
                            ->required(fn (Get $get, string $operation): bool => $operation === 'create' || filled($get('password'))),
                    ])
                    ->columns(2),
                Section::make('Teacher Profile')
                    ->relationship('teacherProfile')
                    ->description('Official school record details for the teacher.')
                    ->schema([
                        TextInput::make('employee_number')
                            ->label('Employee number')
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Select::make('sex')
                            ->options([
                                'male' => 'Male',
                                'female' => 'Female',
                            ])
                            ->native(false),
                        TextInput::make('first_name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true),
                        TextInput::make('middle_name')
                            ->maxLength(255)
                            ->live(onBlur: true),
                        TextInput::make('last_name')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true),
                        TextInput::make('name_suffix')
                            ->label('Suffix')
                            ->maxLength(50)
                            ->placeholder('Jr., Sr., III')
                            ->live(onBlur: true),
                        DatePicker::make('birth_date')
                            ->native(false),
                        DatePicker::make('hire_date')
                            ->native(false),
                        TextInput::make('department')
                            ->maxLength(255),
                        TextInput::make('specialization')
                            ->maxLength(255),
                        TextInput::make('contact_number')
                            ->tel()
                            ->maxLength(20),
                        Textarea::make('address')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }

    protected static function buildFullName(
        ?string $firstName,
        ?string $middleName,
        ?string $lastName,
        ?string $nameSuffix,
    ): string {
        $parts = array_filter([
            $firstName,
            $middleName,
            $lastName,
            $nameSuffix,
        ], fn (?string $value): bool => filled($value));

        return implode(' ', $parts);
    }
}
