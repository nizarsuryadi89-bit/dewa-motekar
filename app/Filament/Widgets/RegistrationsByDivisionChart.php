<?php

namespace App\Filament\Widgets;

use App\Models\Division;
use Filament\Widgets\ChartWidget;

class RegistrationsByDivisionChart extends ChartWidget
{
    protected static ?string $heading = 'Sebaran Pendaftar per Divisi';

    protected static ?string $description = 'Distribusi anggota berdasarkan minat divisi seni.';

    protected static ?int $sort = 3;

    protected static bool $isLazy = false;

    protected static ?string $maxHeight = '280px';

    public static function canView(): bool
    {
        return auth()->user()?->isAdmin() ?? false;
    }

    protected function getData(): array
    {
        $divisions = Division::query()
            ->withCount('memberRegistrations')
            ->orderByDesc('member_registrations_count')
            ->get();

        $labels = $divisions->pluck('name')->all();
        $counts = $divisions->pluck('member_registrations_count')->all();

        if ($labels === []) {
            $labels = ['Belum ada divisi'];
            $counts = [0];
        }

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Pendaftar',
                    'data' => $counts,
                    'backgroundColor' => [
                        '#9e1b32',
                        '#b08b48',
                        '#4c0f1b',
                        '#d8bd84',
                        '#741223',
                        '#8c6c34',
                    ],
                    'borderColor' => '#ffffff',
                    'borderWidth' => 2,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
