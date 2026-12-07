<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\Site;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $surabayaSite = Site::where('code', 'SITE-SBY-01')->firstOrFail();
        $sidoarjoSite = Site::where('code', 'SITE-SDA-02')->firstOrFail();

        $employees = [
            // 5 Karyawan Site Surabaya
            [
                'employee_code' => 'OS-001',
                'full_name' => 'Budi Santoso',
                'position' => 'Security',
                'site_id' => $surabayaSite->id,
                'is_active' => true,
            ],
            [
                'employee_code' => 'OS-002',
                'full_name' => 'Siti Rahmawati',
                'position' => 'Receptionist',
                'site_id' => $surabayaSite->id,
                'is_active' => true,
            ],
            [
                'employee_code' => 'OS-003',
                'full_name' => 'Andi Wijaya',
                'position' => 'Cleaning Service',
                'site_id' => $surabayaSite->id,
                'is_active' => true,
            ],
            [
                'employee_code' => 'OS-004',
                'full_name' => 'Dewi Lestari',
                'position' => 'Admin Support',
                'site_id' => $surabayaSite->id,
                'is_active' => true,
            ],
            [
                'employee_code' => 'OS-005',
                'full_name' => 'Dimas Saputra',
                'position' => 'Teknisi Gedung',
                'site_id' => $surabayaSite->id,
                'is_active' => true,
            ],

            // 5 Karyawan Site Sidoarjo
            [
                'employee_code' => 'OS-006',
                'full_name' => 'Rizky Pratama',
                'position' => 'Security',
                'site_id' => $sidoarjoSite->id,
                'is_active' => true,
            ],
            [
                'employee_code' => 'OS-007',
                'full_name' => 'Nurul Hidayah',
                'position' => 'Cleaning Service',
                'site_id' => $sidoarjoSite->id,
                'is_active' => true,
            ],
            [
                'employee_code' => 'OS-008',
                'full_name' => 'Hendra Kusuma',
                'position' => 'Teknisi Lapangan',
                'site_id' => $sidoarjoSite->id,
                'is_active' => true,
            ],
            [
                'employee_code' => 'OS-009',
                'full_name' => 'Fajar Nugroho',
                'position' => 'Operator Logistik',
                'site_id' => $sidoarjoSite->id,
                'is_active' => true,
            ],
            [
                'employee_code' => 'OS-010',
                'full_name' => 'Rina Oktaviani',
                'position' => 'Admin Gudang',
                'site_id' => $sidoarjoSite->id,
                'is_active' => true,
            ],
        ];

        foreach ($employees as $employee) {
            Employee::updateOrCreate(
                ['employee_code' => $employee['employee_code']],
                $employee
            );
        }
    }
}
