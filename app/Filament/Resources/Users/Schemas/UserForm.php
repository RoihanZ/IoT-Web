<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Hidden;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        $userLogin = auth()->user();

        return $schema
            ->components([
                Section::make('Profile Information')
                    ->description('User name and login credentials details.')
                    ->schema([
                        TextInput::make('name')
                            ->label('Name')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('email')
                            ->label('Email Address')
                            ->email()
                            ->unique(ignoreRecord: true)
                            ->required()
                            ->maxLength(100),

                        TextInput::make('password')
                            ->label('Password')
                            ->password()
                            ->required(fn($context) => $context === 'create')
                            ->dehydrated(fn($state) => filled($state))
                            ->maxLength(255),
                    ]),

                Section::make('Role Management')
                    ->description('Set user role and manager relationship.')
                    ->schema([
                        Select::make('role')
                            ->label('Role')
                            ->options(function () use ($userLogin) {
                                if ($userLogin->role === 'admin') {
                                    return [
                                        'admin' => 'Admin',
                                        'owner' => 'Owner',
                                        'petani' => 'Farmer',
                                    ];
                                }
                                // If logged in as Owner, they can ONLY create Farmers
                                return [
                                    'petani' => 'Farmer',
                                ];
                            })
                            ->default('petani')
                            ->required()
                            ->native(false)
                            ->live()
                            ->disabled(fn() => $userLogin->role !== 'admin'), // Non-admins cannot change roles

                        $userLogin->role === 'admin'
                            ? Select::make('owner_id')
                                ->label('Owner / Manager')
                                ->relationship(
                                    name: 'owner',
                                    titleAttribute: 'name',
                                    modifyQueryUsing: fn($query) => $query->where('role', 'owner')
                                )
                                ->searchable()
                                ->preload()
                                ->visible(fn($get) => $get('role') === 'petani')
                                ->required(fn($get) => $get('role') === 'petani')
                            : Hidden::make('owner_id')
                                ->default($userLogin->id), // Automatically assigned to the logged-in Owner's ID
                    ]),
            ]);
    }
}