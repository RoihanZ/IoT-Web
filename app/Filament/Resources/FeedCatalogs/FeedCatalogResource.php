<?php

namespace App\Filament\Resources\FeedCatalogs;

use App\Filament\Resources\FeedCatalogs\Pages\CreateFeedCatalog;
use App\Filament\Resources\FeedCatalogs\Pages\EditFeedCatalog;
use App\Filament\Resources\FeedCatalogs\Pages\ListFeedCatalogs;
use App\Filament\Resources\FeedCatalogs\Schemas\FeedCatalogForm;
use App\Filament\Resources\FeedCatalogs\Tables\FeedCatalogsTable;
use App\Models\FeedCatalog;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FeedCatalogResource extends Resource
{
    protected static ?string $model = FeedCatalog::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationLabel = 'Feed Catalog';

    protected static ?string $pluralModelLabel = 'Feed Catalog';

    protected static ?int $navigationSort = 5;

    public static function form(Schema $schema): Schema
    {
        return FeedCatalogForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FeedCatalogsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();

        $query = parent::getEloquentQuery();

        if ($user->role === 'admin') {
            return $query;
        }

        if ($user->role === 'owner') {
            return $query->where('owner_id', $user->id);
        }

        if ($user->role === 'petani') {
            return $query->where('owner_id', $user->owner_id);
        }

        return $query->where('id', 0);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFeedCatalogs::route('/'),
            'create' => CreateFeedCatalog::route('/create'),
            'edit' => EditFeedCatalog::route('/{record}/edit'),
        ];
    }
}
