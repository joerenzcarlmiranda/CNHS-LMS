<?php

namespace App\Filament\Resources\StudentResource\Schemas;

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

class StudentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Account')
                    ->description('Login credentials for the student account.')
                    ->schema([
                        Hidden::make('role')
                            ->default(UserRole::STUDENT->value),
                        FileUpload::make('avatar')
                            ->label('Photo')
                            ->avatar()
                            ->imageEditor()
                            ->circleCropper()
                            ->disk('public')
                            ->directory('avatars/students')
                            ->visibility('public')
                            ->columnSpanFull(),
                        Hidden::make('name')
                            ->dehydrateStateUsing(fn (Get $get): string => static::buildFullName(
                                $get('studentProfile.first_name'),
                                $get('studentProfile.middle_name'),
                                $get('studentProfile.last_name'),
                                $get('studentProfile.name_suffix'),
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
                Section::make('Student Profile')
                    ->relationship('studentProfile')
                    ->description('Official school record details for the learner.')
                    ->schema([
                        TextInput::make('lrn')
                            ->label('LRN')
                            ->helperText('12-digit Learner Reference Number')
                            ->rule('digits:12')
                            ->unique(ignoreRecord: true)
                            ->maxLength(12),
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
                        TextInput::make('contact_number')
                            ->tel()
                            ->maxLength(20),
                        Textarea::make('address')
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('guardian_name')
                            ->maxLength(255),
                        TextInput::make('guardian_contact')
                            ->tel()
                            ->maxLength(20),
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
