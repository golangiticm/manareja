<?php

namespace App\Filament\Widgets;

use App\Models\PageVisit;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class VisitChart extends ChartWidget
{
    protected static ?int $sort = 1;

    protected function getData(): array
    {
        // Ambil data kunjungan per bulan selama 12 bulan terakhir
        $visits = PageVisit::select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('COUNT(*) as total')
        )
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->pluck('total', 'month');

        // Pastikan semua bulan ada (meskipun 0 kunjungan)
        $months = collect(range(1, 12))->map(function ($month) use ($visits) {
            return $visits[$month] ?? 0;
        });

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Kunjungan',
                    'data' => $months->values(),
                    'fill' => true,
                    'backgroundColor' => 'rgba(59, 130, 246, 0.3)', // biru transparan
                    'borderColor' => '#3b82f6', // biru utama
                    'tension' => 0.4, // kurva lembut
                ],
            ],
            'labels' => [
                'Jan',
                'Feb',
                'Mar',
                'Apr',
                'Mei',
                'Jun',
                'Jul',
                'Agu',
                'Sep',
                'Okt',
                'Nov',
                'Des'
            ],
        ];
    }

    protected function getType(): string
    {
        return 'line'; // bisa diganti ke 'bar' atau 'area'
    }
}
