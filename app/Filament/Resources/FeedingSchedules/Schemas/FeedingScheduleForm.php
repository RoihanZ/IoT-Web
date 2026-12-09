<?php

namespace App\Filament\Resources\FeedingSchedules\Schemas;

use App\Models\FeedingSchedule;
use App\Models\ManagementDevice;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Illuminate\Database\Eloquent\Builder;

class FeedingScheduleForm
{
    public static function configure($form)
    {
        return $form->schema([
            Section::make('Feeding Schedule Configuration')
                ->description('Specify which device will operate. The system will automatically divide the daily feed portion equally.')
                ->schema([
                    Select::make('device_id')
                        ->label('Select Device')
                        ->relationship(
                            name: 'device',
                            titleAttribute: 'name',
                            modifyQueryUsing: function (Builder $query) {
                                $user = auth()->user();

                                if ($user->role === 'admin') {
                                    return $query;
                                }

                                if ($user->role === 'owner') {
                                    return $query->whereHas('pond', function ($q) use ($user) {
                                        $q->where('owner_id', $user->id);
                                    });
                                }

                                if ($user->role === 'petani') {
                                    return $query->whereHas('pond', function ($q) use ($user) {
                                        $q->where('owner_id', $user->owner_id);
                                    });
                                }

                                return $query->where('id', 0);
                            }
                        )
                        ->getOptionLabelFromRecordUsing(
                            fn($record) => "{$record->name} - {$record->pond?->name}"
                        )
                        ->searchable()
                        ->preload()
                        ->live()
                        ->required()
                        ->afterStateUpdated(function ($state, $set) {
                            if (!$state) {
                                return;
                            }

                            $user = auth()->user();

                            $deviceQuery = ManagementDevice::query()
                                ->with(['pond.fishProfile']);

                            if ($user->role === 'owner') {
                                $deviceQuery->whereHas('pond', function ($q) use ($user) {
                                    $q->where('owner_id', $user->id);
                                });
                            }

                            if ($user->role === 'petani') {
                                $deviceQuery->whereHas('pond', function ($q) use ($user) {
                                    $q->where('owner_id', $user->owner_id);
                                });
                            }

                            if (!in_array($user->role, ['admin', 'owner', 'petani'])) {
                                return;
                            }

                            $device = $deviceQuery->find($state);

                            if (!$device || !$device->pond || !$device->pond->fishProfile) {
                                return;
                            }

                            $pond = $device->pond;
                            $profile = $pond->fishProfile;

                            $biomassaGram
                                = (float) $pond->seed_count
                                * (float) $pond->current_mbw;

                            $totalPakanHarian
                                = $biomassaGram
                                * ((float) $profile->feeding_rate / 100);

                            $jumlahJadwal
                                = FeedingSchedule::query()
                                    ->where('device_id', $state)
                                    ->count() + 1;

                            $porsiPerJadwal
                                = $jumlahJadwal > 0
                                    ? $totalPakanHarian / $jumlahJadwal
                                    : 0;

                            $set(
                                'amount_gram',
                                round($porsiPerJadwal)
                            );
                        }),

                    Grid::make(2)->schema([
                        TimePicker::make('feed_time')
                            ->label('Feeding Time')
                            ->seconds(false)
                            ->required(),

                        TextInput::make('amount_gram')
                            ->label('Feed Amount (Grams)')
                            ->numeric()
                            ->suffix('g')
                            ->helperText('The system will automatically adjust this portion to maintain accurate daily feeding totals.')
                            ->required(),
                    ]),

                    Grid::make(2)->schema([
                        Toggle::make('is_fuzzy_enabled')
                            ->label('Enable Fuzzy Logic')
                            ->helperText('Automatically adjust feed quantity based on real-time pH & temperature.')
                            ->default(true),

                        Toggle::make('is_active')
                            ->label('Active Schedule')
                            ->default(true),
                    ]),
                ]),
        ]);
    }
}