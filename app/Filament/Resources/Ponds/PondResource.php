<?php

namespace App\Filament\Resources\Ponds;

use App\Filament\Resources\Ponds\Pages\CreatePond;
use App\Filament\Resources\Ponds\Pages\EditPond;
use App\Filament\Resources\Ponds\Pages\ListPonds;
use App\Filament\Resources\Ponds\Schemas\PondForm;
use App\Filament\Resources\Ponds\Tables\PondsTable;
use App\Models\Pond;
use Illuminate\Database\Eloquent\Builder;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class PondResource extends Resource
{
    protected static ?string $model = Pond::class;

    protected static \BackedEnum|string|null $navigationIcon = 'lucide-waves';

    protected static ?string $navigationLabel = 'Ponds Management';

    protected static ?string $pluralModelLabel = 'Ponds Management';

    public static function form(Schema $schema): Schema
    {
        return PondForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PondsTable::configure($table);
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

        return $query;
    }

    public static function canCreate(): bool
    {
        return in_array(auth()->user()->role, ['admin', 'owner']);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPonds::route('/'),
            'create' => CreatePond::route('/create'),
            'edit' => EditPond::route('/{record}/edit'),
        ];
    }
}
