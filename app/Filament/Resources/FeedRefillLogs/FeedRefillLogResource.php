<?php

namespace App\Filament\Resources\FeedRefillLogs;

use App\Filament\Resources\FeedRefillLogs\Pages\ListFeedRefillLogs;
use App\Filament\Resources\FeedRefillLogs\Tables\FeedRefillLogsTable;
use App\Models\FeedRefillLog;
use Filament\Resources\Resource;
use Filament\Tables\Table;

class FeedRefillLogResource extends Resource
{
    protected static ?string $model = FeedRefillLog::class;

    protected static \BackedEnum|string|null $navigationIcon
        = 'heroicon-o-arrow-down-tray';

    protected static ?string $navigationLabel
        = 'Feed Refill Logs';

    protected static ?string $pluralModelLabel
        = 'Feed Refill Logs';

    protected static ?int $navigationSort
        = 6;

    public static function table(Table $table): Table
    {
        return FeedRefillLogsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFeedRefillLogs::route('/'),
        ];
    }
}
