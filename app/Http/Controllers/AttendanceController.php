<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Site;
use App\Services\AttendanceService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function __construct(
        private readonly AttendanceService $attendanceService
    ) {}

    public function index(Request $request): View|JsonResponse
    {
        $today = Carbon::today()->toDateString();
        $yesterday = Carbon::yesterday()->toDateString();

        $filterDate = $request->input('date');
        $filterSiteId = $request->input('site_id');
        $filterSearch = trim((string) $request->input('search', ''));

        $attendanceQuery = Attendance::query()
            ->with(['employee', 'site'])
            ->when($filterDate, fn ($q) => $q->whereDate('attendance_date', $filterDate))
            ->when($filterSiteId, fn ($q) => $q->where('site_id', $filterSiteId))
            ->when($filterSearch !== '', function ($q) use ($filterSearch) {
                $q->whereHas('employee', function ($employeeQuery) use ($filterSearch) {
                    $employeeQuery->where('full_name', 'like', "%{$filterSearch}%")
                        ->orWhere('employee_code', 'like', "%{$filterSearch}%");
                });
            })
            ->orderByDesc('attendance_date')
            ->orderByDesc('clock_in_at');

        $attendances = $attendanceQuery->paginate(10)->withQueryString()->fragment('riwayat-absensi');

        if ($request->ajax()) {
            return response()->json([
                'html' => view('attendance._history', [
                    'attendances' => $attendances,
                ])->render(),
                'total' => $attendances->total(),
                'filters' => [
                    'date' => $filterDate ?? '',
                    'site_id' => $filterSiteId ?? '',
                    'search' => $filterSearch,
                ],
            ]);
        }

        $sites = Site::query()
            ->withCount([
                'employees as active_employees_count' => fn ($q) => $q->where('is_active', true),
                'attendances as today_present_count' => fn ($q) => $q->whereDate('attendance_date', $today)->whereNotNull('clock_in_at'),
                'attendances as today_completed_count' => fn ($q) => $q->whereDate('attendance_date', $today)->whereNotNull('clock_out_at'),
            ])
            ->orderBy('name')
            ->get();

        $employees = Employee::query()
            ->with(['site', 'todayAttendance'])
            ->where('is_active', true)
            ->orderBy('site_id')
            ->orderBy('employee_code')
            ->get();

        $totalActiveEmployees = $employees->count();
        $todayAttendances = Attendance::query()
            ->whereDate('attendance_date', $today)
            ->get();

        $todayPresentCount = $todayAttendances->whereNotNull('clock_in_at')->count();
        $todayWorkingCount = $todayAttendances->whereNotNull('clock_in_at')->whereNull('clock_out_at')->count();
        $todayCompletedCount = $todayAttendances->whereNotNull('clock_in_at')->whereNotNull('clock_out_at')->count();
        $todayAbsentCount = max(0, $totalActiveEmployees - $todayPresentCount);

        $selectedEmployeeId = old('employee_id') ?? session('selected_employee_id');

        return view('attendance.index', [
            'sites' => $sites,
            'employees' => $employees,
            'attendances' => $attendances,
            'today' => $today,
            'yesterday' => $yesterday,
            'selectedEmployeeId' => $selectedEmployeeId,
            'filters' => [
                'date' => $filterDate,
                'site_id' => $filterSiteId,
                'search' => $filterSearch,
            ],
            'summary' => [
                'total_employees' => $totalActiveEmployees,
                'present' => $todayPresentCount,
                'working' => $todayWorkingCount,
                'completed' => $todayCompletedCount,
                'absent' => $todayAbsentCount,
            ],
        ]);
    }

    public function clockIn(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'notes' => ['nullable', 'string', 'max:200'],
        ], [
            'employee_id.required' => 'Silakan pilih karyawan terlebih dahulu.',
            'employee_id.exists' => 'Data karyawan tidak ditemukan.',
            'notes.max' => 'Catatan maksimal 200 karakter.',
        ]);

        $employee = Employee::with('site')->findOrFail($validated['employee_id']);

        $attendance = $this->attendanceService->clockIn(
            $employee,
            $validated['notes'] ?? null
        );

        return redirect()
            ->route('attendance.index')
            ->with('selected_employee_id', $employee->id)
            ->with('success', sprintf(
                'Absen masuk berhasil! %s (%s) tercatat masuk di %s pada pukul %s WIB.',
                $employee->full_name,
                $employee->employee_code,
                $attendance->site->name,
                $attendance->clock_in_at->format('H:i:s')
            ));
    }

    public function clockOut(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_id' => ['required', 'integer', 'exists:employees,id'],
            'notes' => ['nullable', 'string', 'max:200'],
        ], [
            'employee_id.required' => 'Silakan pilih karyawan terlebih dahulu.',
            'employee_id.exists' => 'Data karyawan tidak ditemukan.',
            'notes.max' => 'Catatan maksimal 200 karakter.',
        ]);

        $employee = Employee::with('site')->findOrFail($validated['employee_id']);

        $attendance = $this->attendanceService->clockOut(
            $employee,
            $validated['notes'] ?? null
        );

        return redirect()
            ->route('attendance.index')
            ->with('selected_employee_id', $employee->id)
            ->with('success', sprintf(
                'Absen pulang berhasil! %s (%s) tercatat pulang dari %s pada pukul %s WIB.',
                $employee->full_name,
                $employee->employee_code,
                $attendance->site->name,
                $attendance->clock_out_at->format('H:i:s')
            ));
    }
}
