<?php

namespace App\Filament\Resources\FeedingSchedules;

use App\Filament\Resources\FeedingSchedules\Pages\CreateFeedingSchedule;
use App\Filament\Resources\FeedingSchedules\Pages\EditFeedingSchedule;
use App\Filament\Resources\FeedingSchedules\Pages\ListFeedingSchedules;
use App\Filament\Resources\FeedingSchedules\Schemas\FeedingScheduleForm;
use App\Filament\Resources\FeedingSchedules\Tables\FeedingSchedulesTable;
use App\Models\FeedingSchedule;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FeedingScheduleResource extends Resource
{
    protected static ?string $model = FeedingSchedule::class;

    protected static \BackedEnum|string|null $navigationIcon = 'lucide-calendar-clock';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return FeedingScheduleForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FeedingSchedulesTable::configure($table);
    }

    // PROTEKSI KEAMANAN DATA
    public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();
        $query = parent::getEloquentQuery();

        if ($user->role === 'admin') {
            return $query;
        }

        if ($user->role === 'owner') {
            // Hanya lihat jadwal pakan yang alatnya ada di kolam milik owner ini
            return $query->whereHas('device.pond', function ($q) use ($user) {
                $q->where('owner_id', $user->id);
            });
        }

        if ($user->role === 'petani') {
            // Hanya lihat jadwal pakan milik bosnya (owner_id pada petani)
            return $query->whereHas('device.pond', function ($q) use ($user) {
                $q->where('owner_id', $user->owner_id);
            });
        }

        return $query;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFeedingSchedules::route('/'),
            'create' => CreateFeedingSchedule::route('/create'),
            'edit' => EditFeedingSchedule::route('/{record}/edit'),
        ];
    }
}
