<?php

namespace App\Filament\Widgets;

use App\Models\Province;
use App\Models\WorkData;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Leandrocfe\FilamentApexCharts\Widgets\ApexChartWidget;

class ProvinsiDistributionChart extends ApexChartWidget
{
    use HasWidgetShield;

    /**
     * Chart Id
     */
    protected static ?string $chartId = 'provinsiDistributionChart';

    /**
     * Widget Title
     */
    protected static ?string $heading = 'Top 10 Provinsi - Distribusi Anggota';

    /**
     * Widget Column Span
     */
    protected int|string|array $columnSpan = 1;

    /**
     * Polling Interval - Refresh setiap 5 menit
     */
    protected ?string $pollingInterval = '300s';

    /**
     * Chart options (series, labels, types, size, animations...)
     * https://apexcharts.com/docs/options
     */
    protected function getOptions(): array
    {
        $user = Auth::user();
        $query = WorkData::query();

        // Filter berdasarkan wilayah admin
        if (! $user->hasRole('super_admin')) {
            $management = $user->managements()->first();
            if ($management) {
                match ($management->wilayah_type) {
                    'provinsi' => $query->where('work_province_id', $management->wilayah_id),
                    'kabupaten' => $query->where('work_regency_id', $management->wilayah_id),
                    'kecamatan' => $query->where('work_district_id', $management->wilayah_id),
                    'desa' => $query->where('work_village_id', $management->wilayah_id),
                    default => null,
                };
            }
        }

        // Ambil data top 10 provinsi
        $data = $query->select('work_province_id', DB::raw('COUNT(*) as total'))
            ->whereNotNull('work_province_id')
            ->groupBy('work_province_id')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // Ambil nama provinsi
        $provinceIds = $data->pluck('work_province_id')->toArray();
        $provinces = Province::whereIn('id', $provinceIds)
            ->pluck('name', 'id')
            ->toArray();

        $categories = [];
        $series = [];

        foreach ($data as $item) {
            $categories[] = $provinces[$item->work_province_id] ?? 'Unknown';
            $series[] = $item->total;
        }

        // Jika tidak ada data, beri data kosong
        if (empty($series)) {
            $categories = ['Tidak Ada Data'];
            $series = [0];
        }

        return [
            'chart' => [
                'type' => 'bar',
                'height' => 350,
            ],
            'series' => [
                [
                    'name' => 'Jumlah Anggota',
                    'data' => $series,
                ],
            ],
            'xaxis' => [
                'categories' => $categories,
                'labels' => [
                    'rotate' => -45,
                    'style' => [
                        'fontSize' => '12px',
                    ],
                ],
            ],
            'yaxis' => [
                'title' => [
                    'text' => 'Jumlah Anggota',
                ],
            ],
            'plotOptions' => [
                'bar' => [
                    'horizontal' => false,
                    'columnWidth' => '55%',
                    'borderRadius' => 5,
                    'dataLabels' => [
                        'position' => 'top',
                    ],
                ],
            ],
            'dataLabels' => [
                'enabled' => true,
                'offsetY' => -20,
                'style' => [
                    'fontSize' => '12px',
                    'colors' => ['#304758'],
                ],
            ],
            'colors' => ['#3b82f6'],
            'grid' => [
                'borderColor' => '#e0e0e0',
            ],
        ];
    }
}
