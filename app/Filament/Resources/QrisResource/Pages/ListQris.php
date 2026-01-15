<?php

namespace App\Filament\Resources\QrisResource\Pages;

use App\Filament\Resources\QrisResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Database\Eloquent\Builder;
use Filament\Resources\Pages\ListRecords\Tab;

class ListQris extends ListRecords
{
    protected static string $resource = QrisResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
            ->label("QRIS Baru"),
        ];
    }

    public function getTabs(): array
    {
        return [
            'all' => Tab::make('Semua'),
            'brc' => Tab::make('Gereja')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('type', 'brc')),
            'yys' => Tab::make('Yayasan')
                ->modifyQueryUsing(fn(Builder $query) => $query->where('type', 'yys')),
        ];
    }
}
