<?php

namespace App\Filament\Resources\BankResource\Pages;

use App\Filament\Resources\BankResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Filament\Resources\Pages\ListRecords\Tab;


class ListBanks extends ListRecords
{
    protected static string $resource = BankResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label("Rekening Baru"),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('Semua'),
            'gereja' => Tab::make('Gereja')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('type', 'gereja')),
            'yayasan' => Tab::make('Yayasan')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('type', 'yayasan')),
        ];
    }
}
