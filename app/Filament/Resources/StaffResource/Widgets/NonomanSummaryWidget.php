<?php

namespace App\Filament\Resources\StaffResource\Widgets;

use App\Models\Staff;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\DB;

class NonomanSummaryWidget extends Widget
{
    protected static string $view = 'filament.resources.staff-resource.widgets.nonoman-summary-widget';

    protected int|string|array $columnSpan = 'full';

    /**
     * @return array<string, mixed>
     */
    protected function getViewData(): array
    {
        $total = Staff::query()
            ->where('category', 'sanggar')
            ->count();

        $byCategory = Staff::query()
            ->where('category', 'sanggar')
            ->select(
                DB::raw("COALESCE(NULLIF(TRIM(class_name), ''), 'Belum Diisi') as category_name"),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('category_name')
            ->orderByDesc('total')
            ->orderBy('category_name')
            ->get();

        return [
            'total' => $total,
            'byCategory' => $byCategory,
        ];
    }
}
