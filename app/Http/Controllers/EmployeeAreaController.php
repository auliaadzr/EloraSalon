<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;

// Halaman baca-saja untuk pegawai
class EmployeeAreaController extends Controller
{
    public function schedule()
    {
        $employee = $this->employee();
        $schedules = $employee->schedules()
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        return view('employee.schedule', compact('employee', 'schedules'));
    }

    public function services()
    {
        $employee = $this->employee();
        $services = Service::where('branch_id', $employee->branch_id)
            ->orderBy('name')
            ->get();

        return view('employee.services', compact('employee', 'services'));
    }

    private function employee(): Employee
    {
        $employee = Auth::user()->employee;
        abort_unless($employee, 403, 'Akun Anda belum terhubung dengan data pegawai.');

        return $employee;
    }
}