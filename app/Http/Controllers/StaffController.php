<?php

namespace App\Http\Controllers;

use App\Models\AttendanceDetail;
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

    public function show(Staff $staff): View
    {
        abort_unless($staff->category === 'sanggar', 404);

        $staff->load([
            'division',
            'achievements' => fn ($query) => $query->orderByDesc('year'),
        ]);

        $attendanceRecords = AttendanceDetail::query()
            ->with(['attendance.coach', 'attendance.user'])
            ->where(function ($query) use ($staff): void {
                $query->where('staff_id', $staff->id)
                    ->orWhereHas('memberRegistration', fn ($reg) => $reg->where('name', $staff->name));
            })
            ->join('attendances', 'attendances.id', '=', 'attendance_details.attendance_id')
            ->orderByDesc('attendances.date')
            ->select('attendance_details.*')
            ->get();

        $totalSessions = $attendanceRecords->count();
        $attendanceCount = $attendanceRecords->where('status', 'Hadir')->count();
        $attendanceRate = $totalSessions > 0 ? (int) round(($attendanceCount / $totalSessions) * 100) : 0;
        $recentAttendances = $attendanceRecords->take(8);

        $angkatan = $staff->angkatan ?: ($staff->created_at?->format('Y') ?? '-');

        return view('staff_detail', compact(
            'staff',
            'attendanceCount',
            'totalSessions',
            'attendanceRate',
            'recentAttendances',
            'angkatan',
        ));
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
