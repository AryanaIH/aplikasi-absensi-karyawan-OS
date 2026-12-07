<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AttendanceService
{
    /**
     * Catat absen masuk untuk karyawan pada hari ini.
     *
     * @throws ValidationException
     */
    public function clockIn(Employee $employee, ?string $notes = null): Attendance
    {
        if (! $employee->is_active) {
            throw ValidationException::withMessages([
                'employee_id' => "{$employee->full_name} berstatus nonaktif dan tidak dapat melakukan absensi.",
            ]);
        }

        $now = Carbon::now();
        $today = $now->toDateString();

        return DB::transaction(function () use ($employee, $notes, $now, $today): Attendance {
            $existing = Attendance::query()
                ->where('employee_id', $employee->id)
                ->whereDate('attendance_date', $today)
                ->lockForUpdate()
                ->first();

            if ($existing && $existing->clock_in_at !== null) {
                $time = $existing->clock_in_at->format('H:i');

                throw ValidationException::withMessages([
                    'employee_id' => "{$employee->full_name} sudah melakukan absen masuk hari ini pada pukul {$time} WIB.",
                ]);
            }

            if ($existing) {
                $existing->update([
                    'site_id' => $employee->site_id,
                    'clock_in_at' => $now,
                    'notes' => $notes ?? $existing->notes,
                ]);

                return $existing->fresh(['employee', 'site']);
            }

            $attendance = Attendance::create([
                'employee_id' => $employee->id,
                'site_id' => $employee->site_id,
                'attendance_date' => $today,
                'clock_in_at' => $now,
                'notes' => $notes,
            ]);

            return $attendance->load(['employee', 'site']);
        });
    }

    /**
     * Catat absen pulang untuk karyawan pada hari ini.
     *
     * @throws ValidationException
     */
    public function clockOut(Employee $employee, ?string $notes = null): Attendance
    {
        if (! $employee->is_active) {
            throw ValidationException::withMessages([
                'employee_id' => "{$employee->full_name} berstatus nonaktif dan tidak dapat melakukan absensi.",
            ]);
        }

        $now = Carbon::now();
        $today = $now->toDateString();

        return DB::transaction(function () use ($employee, $notes, $now, $today): Attendance {
            $existing = Attendance::query()
                ->where('employee_id', $employee->id)
                ->whereDate('attendance_date', $today)
                ->lockForUpdate()
                ->first();

            if (! $existing || $existing->clock_in_at === null) {
                throw ValidationException::withMessages([
                    'employee_id' => "{$employee->full_name} belum melakukan absen masuk hari ini. Silakan absen masuk terlebih dahulu sebelum absen pulang.",
                ]);
            }

            if ($existing->clock_out_at !== null) {
                $time = $existing->clock_out_at->format('H:i');

                throw ValidationException::withMessages([
                    'employee_id' => "{$employee->full_name} sudah melakukan absen pulang hari ini pada pukul {$time} WIB.",
                ]);
            }

            $mergedNotes = $existing->notes;
            if ($notes !== null && $notes !== '') {
                $mergedNotes = $existing->notes
                    ? "{$existing->notes} | Pulang: {$notes}"
                    : $notes;
            }

            $existing->update([
                'clock_out_at' => $now,
                'notes' => $mergedNotes,
            ]);

            return $existing->fresh(['employee', 'site']);
        });
    }
}
