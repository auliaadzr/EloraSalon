<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Employee;
use App\Models\Reservation;
use App\Models\Service;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    // Dashboard Admin: ringkasan seluruh cabang
    public function admin()
    {
        $totals = [
            'branches' => Branch::count(),
            'employees' => Employee::count(),
            'services' => Service::count(),
            'reservations' => Reservation::count(),
        ];

        // Hasil: ['pending' => 2, 'confirmed' => 1, ...]
        $statusCounts = Reservation::selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $latestReservations = Reservation::with(['branch', 'employee'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('totals', 'statusCounts', 'latestReservations'));
    }

    // Dashboard Pegawai: hanya data cabang dan reservasi miliknya
    public function employee()
    {
        $employee = Auth::user()->employee;

        if (! $employee) {
            abort(403, 'Akun Anda belum terhubung dengan data pegawai.');
        }

        $stats = [
            'today' => $this->visibleReservations($employee)
                ->whereDate('reservation_date', today())->count(),
            'pending' => $this->visibleReservations($employee)
                ->where('status', 'pending')->count(),
            'total' => $this->visibleReservations($employee)->count(),
        ];

        $upcoming = $this->visibleReservations($employee)
            ->with('employee')
            ->whereDate('reservation_date', '>=', today())
            ->whereIn('status', ['pending', 'confirmed'])
            ->orderBy('reservation_date')
            ->orderBy('reservation_time')
            ->take(5)
            ->get();

        $schedules = $employee->schedules()->orderBy('day_of_week')->get();

        return view('employee.dashboard', compact('employee', 'stats', 'upcoming', 'schedules'));
    }

    // Reservasi yang boleh dilihat pegawai: di cabangnya, yang ditugaskan
    // kepadanya atau yang belum ditugaskan ke siapa pun.
    private function visibleReservations(Employee $employee)
    {
        return Reservation::where('branch_id', $employee->branch_id)
            ->where(function ($query) use ($employee) {
                $query->where('employee_id', $employee->id_employees)
                    ->orWhereNull('employee_id');
            });
    }
}