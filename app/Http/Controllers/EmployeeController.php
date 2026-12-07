<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_code' => ['required', 'string', 'max:30', 'unique:employees,employee_code'],
            'full_name' => ['required', 'string', 'max:120'],
            'position' => ['required', 'string', 'max:80'],
            'site_id' => ['required', 'integer', 'exists:sites,id'],
        ], [
            'employee_code.required' => 'ID karyawan wajib diisi.',
            'employee_code.unique' => 'ID karyawan sudah terdaftar.',
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'position.required' => 'Jabatan/posisi wajib diisi.',
            'site_id.required' => 'Site penempatan wajib dipilih.',
            'site_id.exists' => 'Site penempatan tidak valid.',
        ]);

        $employee = Employee::create([
            'employee_code' => strtoupper(trim($validated['employee_code'])),
            'full_name' => trim($validated['full_name']),
            'position' => trim($validated['position']),
            'site_id' => $validated['site_id'],
            'is_active' => true,
        ]);

        return redirect()
            ->route('attendance.index')
            ->with('selected_employee_id', $employee->id)
            ->with('success', "Karyawan {$employee->full_name} ({$employee->employee_code}) berhasil ditambahkan.");
    }
}
