<?php

namespace App\Filament\Resources\ManagementDevices;

use App\Filament\Resources\ManagementDevices\Pages\CreateManagementDevice;
use App\Filament\Resources\ManagementDevices\Pages\EditManagementDevice;
use App\Filament\Resources\ManagementDevices\Pages\ListManagementDevices;
use App\Filament\Resources\ManagementDevices\Schemas\ManagementDeviceForm;
use App\Filament\Resources\ManagementDevices\Tables\ManagementDevicesTable;
use App\Models\ManagementDevice;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class ManagementDeviceResource extends Resource
{
    protected static ?string $model = ManagementDevice::class;

    protected static \BackedEnum|string|null $navigationIcon = 'lucide-cpu';

    protected static ?int $navigationSort = 8;

    public static function shouldRegisterNavigation(): bool
    {
        return in_array(auth()->user()->role, ['admin', 'owner', 'petani']);
    }

    public static function canCreate(): bool
    {
        return auth()->user()->role === 'admin';
    }

    public static function canEdit($record): bool
    {
        $user = auth()->user();
        if ($user->role === 'admin') {
            return true;
        }

        return $user->role === 'owner' && $record->pond->owner_id === $user->id;
    }

    public static function form(Schema $schema): Schema
    {
        return ManagementDeviceForm::configure($schema);
    }

    public static function getEloquentQuery(): Builder
    {
        $user = auth()->user();
        $query = parent::getEloquentQuery();

        if ($user->role === 'admin') {
            return $query;
        }

        if (in_array($user->role, ['owner', 'petani'])) {
            $ownerId = ($user->role === 'petani') ? $user->owner_id : $user->id;
            return $query->whereHas('pond', fn($q) => $q->where('owner_id', $ownerId));
        }

        return $query->where('id', 0);
    }
    public static function table(Table $table): Table
    {
        return ManagementDevicesTable::configure($table);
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
            'index' => ListManagementDevices::route('/'),
            'create' => CreateManagementDevice::route('/create'),
            'edit' => EditManagementDevice::route('/{record}/edit'),
        ];
    }
}
