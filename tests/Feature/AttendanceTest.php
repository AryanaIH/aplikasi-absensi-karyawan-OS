<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Employee;
use App\Models\Site;
use Carbon\Carbon;
use Database\Seeders\EmployeeSeeder;
use Database\Seeders\SiteSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([SiteSeeder::class, EmployeeSeeder::class]);
    }

    public function test_halaman_utama_menampilkan_sepuluh_karyawan_di_dua_site_surabaya_dan_sidoarjo(): void
    {
        $this->assertSame(2, Site::count());
        $this->assertSame(10, Employee::count());

        $surabayaSite = Site::where('code', 'SITE-SBY-01')->firstOrFail();
        $sidoarjoSite = Site::where('code', 'SITE-SDA-02')->firstOrFail();

        $this->assertSame(5, $surabayaSite->employees()->count());
        $this->assertSame(5, $sidoarjoSite->employees()->count());

        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Site Surabaya');
        $response->assertSee('Site Sidoarjo');
        $response->assertSee('Budi Santoso');
        $response->assertSee('Rina Oktaviani');
    }

    public function test_karyawan_dapat_absen_masuk_dan_pulang_dengan_waktu_otomatis(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-07 08:15:00'));

        $employee = Employee::where('employee_code', 'OS-001')->firstOrFail();

        $inResponse = $this->post(route('attendance.clock-in'), [
            'employee_id' => $employee->id,
            'notes' => 'Shift pagi',
        ]);

        $inResponse->assertRedirect(route('attendance.index'));
        $inResponse->assertSessionHas('success');

        $attendance = Attendance::where('employee_id', $employee->id)
            ->whereDate('attendance_date', '2026-12-07')
            ->first();

        $this->assertNotNull($attendance);
        $this->assertSame($employee->site_id, $attendance->site_id);
        $this->assertSame('08:15:00', $attendance->clock_in_at->format('H:i:s'));
        $this->assertNull($attendance->clock_out_at);

        Carbon::setTestNow(Carbon::parse('2026-12-07 17:05:00'));

        $outResponse = $this->post(route('attendance.clock-out'), [
            'employee_id' => $employee->id,
        ]);

        $outResponse->assertRedirect(route('attendance.index'));
        $outResponse->assertSessionHas('success');

        $attendance->refresh();
        $this->assertSame('17:05:00', $attendance->clock_out_at->format('H:i:s'));
        $this->assertSame('8j 50m', $attendance->workDuration());

        Carbon::setTestNow();
    }

    public function test_mencegah_absen_masuk_lebih_dari_sekali_pada_hari_yang_sama(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-07 08:00:00'));

        $employee = Employee::where('employee_code', 'OS-002')->firstOrFail();

        $this->post(route('attendance.clock-in'), ['employee_id' => $employee->id])
            ->assertRedirect(route('attendance.index'));

        Carbon::setTestNow(Carbon::parse('2026-12-07 09:00:00'));

        $secondAttempt = $this->post(route('attendance.clock-in'), ['employee_id' => $employee->id]);

        $secondAttempt->assertSessionHasErrors('employee_id');
        $this->assertSame(1, Attendance::where('employee_id', $employee->id)->count());

        Carbon::setTestNow();
    }

    public function test_mencegah_absen_pulang_sebelum_absen_masuk(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-07 17:00:00'));

        $employee = Employee::where('employee_code', 'OS-003')->firstOrFail();

        $response = $this->post(route('attendance.clock-out'), [
            'employee_id' => $employee->id,
        ]);

        $response->assertSessionHasErrors('employee_id');
        $this->assertDatabaseCount('attendances', 0);

        Carbon::setTestNow();
    }

    public function test_mencegah_absen_pulang_lebih_dari_sekali_pada_hari_yang_sama(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-07 08:00:00'));
        $employee = Employee::where('employee_code', 'OS-004')->firstOrFail();

        $this->post(route('attendance.clock-in'), ['employee_id' => $employee->id]);

        Carbon::setTestNow(Carbon::parse('2026-12-07 17:00:00'));
        $this->post(route('attendance.clock-out'), ['employee_id' => $employee->id])
            ->assertSessionHas('success');

        Carbon::setTestNow(Carbon::parse('2026-12-07 18:00:00'));
        $secondClockOut = $this->post(route('attendance.clock-out'), ['employee_id' => $employee->id]);

        $secondClockOut->assertSessionHasErrors('employee_id');

        $attendance = Attendance::where('employee_id', $employee->id)->firstOrFail();
        $this->assertSame('17:00:00', $attendance->clock_out_at->format('H:i:s'));

        Carbon::setTestNow();
    }

    public function test_filter_riwayat_absensi_berdasarkan_tanggal_dan_site(): void
    {
        $surabayaSite = Site::where('code', 'SITE-SBY-01')->firstOrFail();
        $sidoarjoSite = Site::where('code', 'SITE-SDA-02')->firstOrFail();

        $surabayaEmp = Employee::where('employee_code', 'OS-001')->firstOrFail();
        $sidoarjoEmp = Employee::where('employee_code', 'OS-006')->firstOrFail();

        Attendance::create([
            'employee_id' => $surabayaEmp->id,
            'site_id' => $surabayaSite->id,
            'attendance_date' => '2026-12-06',
            'clock_in_at' => '2026-12-06 08:00:00',
            'clock_out_at' => '2026-12-06 17:00:00',
        ]);

        Attendance::create([
            'employee_id' => $sidoarjoEmp->id,
            'site_id' => $sidoarjoSite->id,
            'attendance_date' => '2026-12-07',
            'clock_in_at' => '2026-12-07 08:10:00',
        ]);

        $filterBySite = $this->get(route('attendance.index', [
            'site_id' => $sidoarjoSite->id,
            'date' => '2026-12-07',
        ]));

        $filterBySite->assertStatus(200);
        $filterBySite->assertViewHas('attendances', function ($attendances) use ($sidoarjoEmp) {
            return $attendances->total() === 1
                && $attendances->first()->employee_id === $sidoarjoEmp->id
                && $attendances->first()->clock_in_at->format('H:i') === '08:10';
        });
        $filterBySite->assertSee('08:10');

        $filterByOldDate = $this->get(route('attendance.index', [
            'date' => '2026-12-06',
        ]));

        $filterByOldDate->assertStatus(200);
        $filterByOldDate->assertViewHas('attendances', function ($attendances) use ($surabayaEmp) {
            return $attendances->total() === 1
                && $attendances->first()->employee_id === $surabayaEmp->id
                && $attendances->first()->clock_in_at->format('H:i') === '08:00';
        });
        $filterByOldDate->assertSee('08:00');

        $ajaxToday = $this->get(route('attendance.index', [
            'date' => '2026-12-07',
        ]), ['X-Requested-With' => 'XMLHttpRequest']);

        $ajaxToday->assertStatus(200);
        $ajaxToday->assertJsonPath('total', 1);
        $ajaxToday->assertJsonStructure(['html', 'total', 'filters']);
    }

    public function test_dapat_menambah_karyawan_baru(): void
    {
        $site = Site::firstOrFail();

        $response = $this->post(route('employees.store'), [
            'employee_code' => 'os-011',
            'full_name' => 'Taufik Hidayat',
            'position' => 'Messenger',
            'site_id' => $site->id,
        ]);

        $response->assertRedirect(route('attendance.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('employees', [
            'employee_code' => 'OS-011',
            'full_name' => 'Taufik Hidayat',
            'site_id' => $site->id,
        ]);
    }
}
