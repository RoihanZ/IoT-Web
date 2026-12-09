<?php

namespace App\Filament\Resources\Ponds\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Schemas\Components\Grid;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Placeholder;
use Filament\Actions\Action;
use Filament\Schemas\Schema;
use Filament\Infolists\Components\TextEntry;
use App\Models\FishProfile;
use Illuminate\Support\HtmlString;

class PondForm
{
    public static function configure($form)
    {
        $userLogin = auth()->user();

        return $form->schema([
            Section::make('Basic & Fish Information')
                ->schema([
                    TextInput::make('name')
                        ->label('Pond Name')
                        ->required()
                        ->maxLength(255),

                    Grid::make(2)->schema([
                        Select::make('fish_profile_id')
                            ->label('Fish Species')
                            ->relationship('fishProfile', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->suffixActions([
                                Action::make('view_fish_info')
                                    ->icon('heroicon-m-information-circle')
                                    ->color('info')
                                    ->tooltip('View Parameter Details')
                                    ->visible(fn($get) => $get('fish_profile_id'))
                                    ->modalHeading('Ideal Parameter Details')
                                    ->modalSubmitAction(false)
                                    ->modalWidth('md')
                                    ->infolist(
                                        fn(Schema $schema, $get): Schema => $schema
                                        ->schema([
                                            \Filament\Schemas\Components\Section::make()
                                                ->schema([
                                                    \Filament\Schemas\Components\Grid::make(2)->schema([
                                                        TextEntry::make('feeding_rate')
                                                            ->label('Feeding Rate')
                                                            ->getStateUsing(fn() => FishProfile::find($get('fish_profile_id'))?->feeding_rate)
                                                            ->suffix('% / Day')
                                                            ->weight('bold')
                                                            ->color('primary'),

                                                        TextEntry::make('ideal_ph')
                                                            ->label('pH Range')
                                                            ->getStateUsing(function () use ($get) {
                                                                $fish = FishProfile::find($get('fish_profile_id'));
                                                                return $fish ? "{$fish->min_ph} - {$fish->max_ph}" : '-';
                                                            })
                                                            ->icon('heroicon-m-beaker'),

                                                        TextEntry::make('ideal_temp')
                                                            ->label('Ideal Temp')
                                                            ->getStateUsing(function () use ($get) {
                                                                $fish = FishProfile::find($get('fish_profile_id'));
                                                                return $fish ? "{$fish->min_temp}°C - {$fish->max_temp}°C" : '-';
                                                            })
                                                            ->icon('heroicon-m-sun'),

                                                        TextEntry::make('turbidity')
                                                            ->label('Max Turbidity')
                                                            ->getStateUsing(fn() => FishProfile::find($get('fish_profile_id'))?->max_turbidity ?? '-')
                                                            ->suffix(' NTU')
                                                            ->icon('heroicon-m-eye-slash'),
                                                    ]),
                                                ]),
                                        ])
                                    ),
                            ]),

                        DatePicker::make('seed_date')
                            ->label('Stocking Date')
                            ->default(now()),
                    ]),
                ]),

            Section::make('Dimensions & Stocking Density')
                ->schema([
                    Grid::make(4)->schema([
                        TextInput::make('length')->label('Length (m)')->numeric()->live()->default(0),
                        TextInput::make('width')->label('Width (m)')->numeric()->live()->default(0),
                        TextInput::make('depth')->label('Depth (m)')->numeric()->live()->default(0),
                        TextInput::make('seed_count')->label('Fish Count')->numeric()->live()->default(0)->required(),
                    ]),

                    TextInput::make('current_mbw')
                        ->label('Average Fish Weight (Gram)')
                        ->numeric()
                        ->suffix('grams/fish')
                        ->helperText('Update this number every time you sample fish weight.')
                        ->default(0)
                        ->required(),

                    Placeholder::make('density_preview')
                        ->label('Calculated Stocking Density')
                        ->content(function ($get) {
                            $vol = (float) $get('length') * (float) $get('width') * (float) $get('depth');
                            $count = (int) $get('seed_count');

                            return $vol > 0
                                ? number_format($count / $vol, 2) . ' fish/m³'
                                : 'Enter dimensions to calculate...';
                        }),
                ]),

            Section::make('Status & Owner')
                ->schema([
                    Select::make('status')
                        ->options([
                            'active' => 'Active',
                            'maintenance' => 'Maintenance',
                            'harvested' => 'Harvested',
                        ])
                        ->default('active')
                        ->required(),

                    $userLogin->role === 'admin'
                        ? Select::make('owner_id')
                            ->label('Pond Owner')
                            ->relationship('owner', 'name', fn($query) => $query->where('role', 'owner'))
                            ->searchable()
                            ->preload()
                            ->required()
                        : Hidden::make('owner_id')->default($userLogin->id),
                ]),
        ]);
    }
}