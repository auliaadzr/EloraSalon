<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeSchedule;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class EmployeeScheduleController extends Controller
{
    // Daftar jadwal, bisa difilter per pegawai (?employee=ID)
    public function index(Request $request)
    {
        $employees = Employee::with('branch')->orderBy('name')->get();

        $schedules = EmployeeSchedule::with('employee.branch')
            ->when($request->filled('employee'), fn ($query) => $query->where('employee_id', $request->employee))
            ->orderBy('employee_id')
            ->orderBy('day_of_week')
            ->get();

        return view('admin.schedules.index', compact('schedules', 'employees'));
    }

    // Form tambah
    public function create()
    {
        $employees = Employee::with('branch')->orderBy('name')->get();

        return view('admin.schedules.create', compact('employees'));
    }

    // Simpan jadwal baru
    public function store(Request $request)
    {
        EmployeeSchedule::create($this->validated($request));

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal kerja berhasil ditambahkan.');
    }

    // Form edit
    public function edit(EmployeeSchedule $schedule)
    {
        $employees = Employee::with('branch')->orderBy('name')->get();

        return view('admin.schedules.edit', compact('schedule', 'employees'));
    }

    // Simpan perubahan
    public function update(Request $request, EmployeeSchedule $schedule)
    {
        $schedule->update($this->validated($request, $schedule));

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal kerja berhasil diperbarui.');
    }

    // Hapus jadwal
    public function destroy(EmployeeSchedule $schedule)
    {
        $schedule->delete();

        return redirect()->route('admin.schedules.index')
            ->with('success', 'Jadwal kerja berhasil dihapus.');
    }

    // Validasi dipakai bersama oleh store dan update
    private function validated(Request $request, ?EmployeeSchedule $schedule = null): array
    {
        $data = $request->validate([
            'employee_id' => ['required', 'exists:employees,id_employees'],
            'day_of_week' => [
                'required',
                Rule::in(array_keys(EmployeeSchedule::DAYS)),
                // Satu pegawai hanya boleh punya satu jadwal per hari
                Rule::unique('employee_schedules', 'day_of_week')
                    ->where('employee_id', $request->employee_id)
                    ->ignore($schedule?->id_employee_schedule, 'id_employee_schedule'),
            ],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
        ], [
            'employee_id.required' => 'Pegawai wajib dipilih.',
            'employee_id.exists' => 'Pegawai tidak valid.',
            'day_of_week.required' => 'Hari wajib dipilih.',
            'day_of_week.in' => 'Hari tidak valid.',
            'day_of_week.unique' => 'Jadwal untuk pegawai dan hari ini sudah ada. Edit jadwal yang sudah ada.',
            'start_time.required' => 'Jam mulai wajib diisi.',
            'start_time.date_format' => 'Format jam mulai tidak valid.',
            'end_time.required' => 'Jam selesai wajib diisi.',
            'end_time.date_format' => 'Format jam selesai tidak valid.',
            'end_time.after' => 'Jam selesai harus setelah jam mulai.',
        ]);

        // Jam kerja harus berada dalam jam operasional cabang pegawai
        $employee = Employee::with('branch')->findOrFail($data['employee_id']);
        $open = substr($employee->branch->open_time, 0, 5);
        $close = substr($employee->branch->close_time, 0, 5);

        if ($data['start_time'] < $open) {
            throw ValidationException::withMessages([
                'start_time' => "Jam mulai tidak boleh sebelum jam buka cabang ({$open} - {$close}).",
            ]);
        }

        if ($data['end_time'] > $close) {
            throw ValidationException::withMessages([
                'end_time' => "Jam selesai tidak boleh setelah jam tutup cabang ({$open} - {$close}).",
            ]);
        }

        return $data;
    }
}