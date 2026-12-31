<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffController extends Controller
{
    private const VALID_CATEGORIES = ['sanggar', 'manajemen', 'karyawan', 'pelatih'];

    public function index(Request $request): View
    {
        $rawCategory = $request->query('category');
        $category = in_array($rawCategory, self::VALID_CATEGORIES, true) ? $rawCategory : null;

        return $this->renderStaffList($request, $category);
    }

    public function sanggar(Request $request): View
    {
        return $this->renderStaffList($request, 'sanggar');
    }

    public function manajemen(Request $request): View
    {
        return $this->renderStaffList($request, 'manajemen');
    }

    public function karyawan(Request $request): View
    {
        return $this->renderStaffList($request, 'karyawan');
    }

    public function pelatih(Request $request): View
    {
        return $this->renderStaffList($request, 'pelatih');
    }

    private function renderStaffList(Request $request, ?string $category): View
    {
        $search = trim((string) $request->query('q', ''));
        $isEmployeeCategory = in_array($category, ['manajemen', 'karyawan', 'pelatih'], true);

        $staffs = ($isEmployeeCategory
            ? Employee::query()->where('is_active', true)->where('role_type', $category)
            : Staff::query()->where('category', 'sanggar')
        )
            ->when($search !== '', function ($query) use ($search): void {
                $like = '%'.addcslashes($search, '%_\\').'%';

                $query->where(function ($nested) use ($like): void {
                    $nested->where('name', 'like', $like)
                        ->orWhere('position', 'like', $like)
                        ->orWhere('position_en', 'like', $like);
                });
            })
            ->latest()
            ->orderBy('id')
            ->paginate(24)
            ->withQueryString();

        $pageHeading = match ($category) {
            'manajemen' => __('Data Manajemen'),
            'karyawan' => __('Data Karyawan'),
            'pelatih' => __('Data Pelatih'),
            default => __('Data Nonoman'),
        };

        return view('staff', compact('staffs', 'category', 'search', 'pageHeading'));
    }
}
