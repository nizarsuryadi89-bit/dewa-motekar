<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StaffController extends Controller
{
    private const VALID_CATEGORIES = ['sanggar', 'manajemen', 'karyawan'];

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

    private function renderStaffList(Request $request, ?string $category): View
    {
        $search = trim((string) $request->query('q', ''));
        $isEmployeeCategory = in_array($category, ['manajemen', 'karyawan'], true);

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

        return view('staff', compact('staffs', 'category', 'search'));
    }
}
