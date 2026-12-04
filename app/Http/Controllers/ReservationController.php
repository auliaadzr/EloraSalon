<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Employee;
use App\Models\Reservation;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// Dipakai bersama oleh admin (semua cabang) dan pegawai (cabangnya saja)
class ReservationController extends Controller
{
    // Perubahan status yang diizinkan
    private const TRANSITIONS = [
        'pending' => ['confirmed', 'cancelled'],
        'confirmed' => ['completed', 'cancelled'],
        'completed' => [],
        'cancelled' => [],
    ];

    private const STATUSES = [
        'pending' => 'Menunggu',
        'confirmed' => 'Dikonfirmasi',
        'completed' => 'Selesai',
        'cancelled' => 'Dibatalkan',
    ];

    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'branch_id' => ['nullable', 'integer'],
            'date' => ['nullable', 'date'],
            'status' => ['nullable', 'in:pending,confirmed,completed,cancelled'],
        ]);

        $isAdmin = Auth::user()->isAdmin();

        $reservations = $this->visibleQuery()
            ->with(['branch', 'employee'])
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('booking_code', 'like', "%{$search}%")
                        ->orWhere('customer_name', 'like', "%{$search}%")
                        ->orWhere('customer_phone', 'like', "%{$search}%");
                });
            })
            ->when($isAdmin ? ($filters['branch_id'] ?? null) : null,
                fn ($query, $branchId) => $query->where('branch_id', $branchId))
            ->when($filters['date'] ?? null,
                fn ($query, $date) => $query->whereDate('reservation_date', $date))
            ->when($filters['status'] ?? null,
                fn ($query, $status) => $query->where('status', $status))
            ->orderByDesc('reservation_date')
            ->orderByDesc('reservation_time')
            ->paginate(10)
            ->withQueryString();

        return view('reservations.index', [
            'reservations' => $reservations,
            'branches' => $isAdmin ? Branch::orderBy('name')->get() : collect(),
            'statuses' => self::STATUSES,
            'isAdmin' => $isAdmin,
            'area' => $isAdmin ? 'admin' : 'employee',
        ]);
    }

    public function show(Reservation $reservation)
    {
        $this->ensureVisible($reservation);
        $reservation->load(['branch', 'employee', 'details.service']);

        $isAdmin = Auth::user()->isAdmin();

        return view('reservations.show', [
            'reservation' => $reservation,
            'nextStatuses' => self::TRANSITIONS[$reservation->status] ?? [],
            'statuses' => self::STATUSES,
            'employees' => $isAdmin
                ? Employee::where('branch_id', $reservation->branch_id)->orderBy('name')->get()
                : collect(),
            'isAdmin' => $isAdmin,
            'area' => $isAdmin ? 'admin' : 'employee',
        ]);
    }

    public function updateStatus(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'status' => ['required', 'in:confirmed,completed,cancelled'],
        ]);

        DB::transaction(function () use ($reservation, $data) {
            $locked = $this->lock($reservation);
            $this->ensureVisible($locked);

            if (! in_array($data['status'], self::TRANSITIONS[$locked->status] ?? [], true)) {
                throw ValidationException::withMessages([
                    'status' => 'Perubahan status ini tidak diizinkan.',
                ]);
            }

            // Pegawai yang memproses reservasi tanpa pegawai otomatis mengambilnya
            $user = Auth::user();
            if ($user->isEmployee() && ! $locked->employee_id && $data['status'] !== 'cancelled') {
                $this->ensureAvailable($locked, $user->employee);
                $locked->employee_id = $user->employee->id_employees;
            }

            $locked->status = $data['status'];
            $locked->save();
        });

        return back()->with('success', 'Status reservasi berhasil diperbarui.');
    }

    // Khusus admin: menugaskan atau mengganti pegawai
    public function assign(Request $request, Reservation $reservation)
    {
        $data = $request->validate([
            'employee_id' => ['nullable', 'integer', 'exists:employees,id_employees'],
        ]);

        DB::transaction(function () use ($reservation, $data) {
            $locked = $this->lock($reservation);

            if (! in_array($locked->status, ['pending', 'confirmed'], true)) {
                throw ValidationException::withMessages([
                    'employee_id' => 'Reservasi yang selesai atau dibatalkan tidak dapat diubah.',
                ]);
            }

            $employeeId = $data['employee_id'] ?? null;

            if ($employeeId) {
                $this->ensureAvailable($locked, Employee::findOrFail($employeeId));
            }

            $locked->employee_id = $employeeId;
            $locked->save();
        });

        return back()->with('success', 'Pegawai reservasi berhasil diperbarui.');
    }

    private function lock(Reservation $reservation): Reservation
    {
        return Reservation::whereKey($reservation->getKey())->lockForUpdate()->firstOrFail();
    }

    // Admin melihat semua. Pegawai: cabangnya, miliknya atau belum ditugaskan.
    private function visibleQuery()
    {
        $user = Auth::user();
        $query = Reservation::query();

        if ($user->isAdmin()) {
            return $query;
        }

        $employee = $user->employee;
        abort_unless($employee, 403, 'Akun Anda belum terhubung dengan data pegawai.');

        return $query->where('branch_id', $employee->branch_id)
            ->where(function ($q) use ($employee) {
                $q->where('employee_id', $employee->id_employees)
                    ->orWhereNull('employee_id');
            });
    }

    private function ensureVisible(Reservation $reservation): void
    {
        abort_unless(
            $this->visibleQuery()->whereKey($reservation->getKey())->exists(),
            403,
            'Anda tidak memiliki akses ke reservasi ini.'
        );
    }

    // Pegawai harus satu cabang, sedang bekerja, dan tidak bentrok
    private function ensureAvailable(Reservation $reservation, Employee $employee): void
    {
        // Kunci baris pegawai agar dua penugasan tidak lolos bersamaan
        Employee::whereKey($employee->getKey())->lockForUpdate()->first();

        $fail = fn (string $message) => throw ValidationException::withMessages([
            'employee_id' => $message,
        ]);

        if ((int) $employee->branch_id !== (int) $reservation->branch_id) {
            $fail('Pegawai berasal dari cabang lain.');
        }

        $date = $reservation->reservation_date->format('Y-m-d');
        $start = Carbon::parse($date . ' ' . $reservation->reservation_time);
        $end = $start->copy()->addMinutes($reservation->total_duration);

        $works = $employee->schedules()
            ->where('day_of_week', $reservation->reservation_date->dayOfWeekIso)
            ->get()
            ->contains(fn ($s) => $start->gte(Carbon::parse($date . ' ' . $s->start_time))
                && $end->lte(Carbon::parse($date . ' ' . $s->end_time)));

        if (! $works) {
            $fail('Waktu reservasi di luar jadwal kerja ' . $employee->name . '.');
        }

        $clash = Reservation::with('details')
            ->where('employee_id', $employee->getKey())
            ->whereDate('reservation_date', $date)
            ->where('status', '!=', 'cancelled')
            ->whereKeyNot($reservation->getKey())
            ->get()
            ->contains(function ($other) use ($date, $start, $end) {
                $otherStart = Carbon::parse($date . ' ' . $other->reservation_time);
                $otherEnd = $otherStart->copy()->addMinutes($other->total_duration);

                return $start->lt($otherEnd) && $end->gt($otherStart);
            });

        if ($clash) {
            $fail($employee->name . ' sudah memiliki reservasi lain pada jam tersebut.');
        }
    }
}