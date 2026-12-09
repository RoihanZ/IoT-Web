<?php

namespace App\Filament\Resources\FishProfiles;

use App\Filament\Resources\FishProfiles\Pages\CreateFishProfile;
use App\Filament\Resources\FishProfiles\Pages\EditFishProfile;
use App\Filament\Resources\FishProfiles\Pages\ListFishProfiles;
use App\Filament\Resources\FishProfiles\Schemas\FishProfileForm;
use App\Filament\Resources\FishProfiles\Tables\FishProfilesTable;
use App\Models\FishProfile;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class FishProfileResource extends Resource
{
    protected static ?string $model = FishProfile::class;

    protected static \BackedEnum|string|null $navigationIcon = 'lucide-fish';

    protected static ?int $navigationSort = 7;

    public static function form(Schema $schema): Schema
    {
        return FishProfileForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return FishProfilesTable::configure($table);
    }

    public static function canAccess(): bool
    {
        return in_array(auth()->user()->role, ['admin', 'owner', 'petani']);
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->role === 'admin';
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()->role === 'admin';
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()->role === 'admin';
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListFishProfiles::route('/'),
            'create' => CreateFishProfile::route('/create'),
            'edit' => EditFishProfile::route('/{record}/edit'),
        ];
    }
}
