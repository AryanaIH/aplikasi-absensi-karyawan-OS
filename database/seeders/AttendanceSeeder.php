<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::orderBy('employee_code')->get();
        $yesterday = Carbon::today()->subDay();
        $twoDaysAgo = Carbon::today()->subDays(2);

        $sampleShifts = [
            ['07:45:00', '17:02:00'],
            ['07:55:00', '17:05:00'],
            ['06:50:00', '15:10:00'],
            ['08:04:00', '17:15:00'],
            ['07:30:00', '16:40:00'],
            ['06:58:00', '15:05:00'],
            ['08:12:00', '17:20:00'],
            ['07:50:00', '16:58:00'],
            ['07:40:00', '17:10:00'],
            ['08:00:00', '17:00:00'],
        ];

        foreach ([$twoDaysAgo, $yesterday] as $dayOffset => $date) {
            foreach ($employees as $index => $employee) {
                [$inTime, $outTime] = $sampleShifts[$index % count($sampleShifts)];
                $clockIn = Carbon::parse($date->toDateString().' '.$inTime);
                $clockOut = Carbon::parse($date->toDateString().' '.$outTime)->addMinutes($dayOffset * 3);

                Attendance::firstOrCreate(
                    [
                        'employee_id' => $employee->id,
                        'attendance_date' => $date->toDateString(),
                    ],
                    [
                        'site_id' => $employee->site_id,
                        'clock_in_at' => $clockIn,
                        'clock_out_at' => $clockOut,
                        'notes' => 'Shift reguler',
                    ]
                );
            }
        }
    }
}
