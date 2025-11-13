<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;
use Spatie\Permission\Models\Role;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->maxLength(255)
                    ->required(),

                TextInput::make('email')
                    ->maxLength(255)
                    ->email()
                    ->required(),

                TextInput::make('password')
                    ->password()
                    ->minLength(8)
                    ->maxLength(255)
                    ->dehydrated(fn ($state) => filled($state))
                    ->required(fn (?string $context) => $context === 'create')
                    ->label(fn (?string $context) => $context === 'edit' 
                        ? 'Password (kosongkan jika tidak ingin mengubah)' 
                        : 'Password'),


                Select::make('occupation')
                    ->options([
                        'Developer' => 'Developer',
                        'Designer' => 'Designer',
                        'Project Manager' => 'Project Manager', 
                    ])
                    ->required(),
                
                Select::make('role')
                    ->label('Role')
                    ->options(Role::pluck('name', 'id'))
                    ->required(),

                FileUpload::make('photo')
                    ->required()
                    ->image(),
                
            ]);
    }
}