<?php

namespace App\Filament\Widgets;

use App\Models\PageVisit;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Carbon\Carbon;

class VisitStats extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $totalVisits = PageVisit::count();
        $todayVisits = PageVisit::whereDate('created_at', today())->count();
        $uniquePages = PageVisit::select('page')->distinct()->count();

        return [
            Stat::make('Total Kunjungan', number_format($totalVisits))
                ->description('Total seluruh kunjungan website.')
                ->descriptionIcon('heroicon-o-globe-alt')
                ->chart([7, 12, 15, 18, 20, 22, 25])
                ->color('primary'),

            Stat::make('Kunjungan Hari Ini', number_format($todayVisits))
                ->description('Jumlah kunjungan yang tercatat hari ini.')
                ->descriptionIcon('heroicon-o-calendar-days')
                ->chart([5, 10, 18, 25, 30, 28, 35])
                ->color('success'),

            // Stat::make('Halaman Unik Dikunjungi', number_format($uniquePages))
            //     ->description('Total halaman yang pernah dikunjungi.')
            //     ->descriptionIcon('heroicon-o-document-text')
            //     ->chart([3, 5, 8, 10, 12, 15, 18])
            //     ->color('warning'),
        ];
    }
}
