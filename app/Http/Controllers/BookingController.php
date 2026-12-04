<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Employee;
use App\Models\Reservation;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    // Interval jam yang ditawarkan kepada pelanggan (menit)
    private const SLOT_STEP = 30;

    // Form reservasi
    public function create()
    {
        $branches = Branch::with(['services' => fn ($query) => $query
            ->where('status', 'available')
            ->orderBy('name')])
            ->orderBy('name')
            ->get();

        return view('public.reservation', compact('branches'));
    }

    // Data jam tersedia (JSON), dipanggil JavaScript di halaman form
    public function slots(Request $request)
    {
        $data = $request->validate([
            'branch_id' => ['required', 'exists:branches,id_branches'],
            'reservation_date' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:+60 days'],
            'services' => ['required', 'array', 'min:1'],
            'services.*' => ['integer'],
        ]);

        $services = $this->findServices((int) $data['branch_id'], $data['services']);

        if (! $services) {
            return response()->json(['message' => 'Layanan tidak valid untuk cabang ini.'], 422);
        }

        $branch = Branch::findOrFail($data['branch_id']);
        $slots = $this->availableSlots(
            $branch,
            Carbon::parse($data['reservation_date']),
            (int) $services->sum('duration')
        );

        return response()->json([
            'slots' => collect($slots)
                ->map(fn ($employees, $time) => ['time' => (string) $time, 'employees' => $employees])
                ->values(),
        ]);
    }

    // Simpan reservasi
    public function store(Request $request)
    {
        $data = $request->validate([
            'branch_id' => ['required', 'exists:branches,id_branches'],
            'services' => ['required', 'array', 'min:1'],
            'services.*' => ['integer'],
            'reservation_date' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:+60 days'],
            'reservation_time' => ['required', 'date_format:H:i'],
            'employee_id' => ['nullable', 'exists:employees,id_employees'],
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'regex:/^[0-9+\-\s]{8,20}$/'],
        ], [
            'branch_id.required' => 'Cabang wajib dipilih.',
            'branch_id.exists' => 'Cabang tidak valid.',
            'services.required' => 'Pilih minimal satu layanan.',
            'services.min' => 'Pilih minimal satu layanan.',
            'services.*.integer' => 'Layanan tidak valid.',
            'reservation_date.required' => 'Tanggal reservasi wajib diisi.',
            'reservation_date.date' => 'Format tanggal tidak valid.',
            'reservation_date.after_or_equal' => 'Tanggal reservasi tidak boleh di masa lalu.',
            'reservation_date.before_or_equal' => 'Reservasi maksimal 60 hari ke depan.',
            'reservation_time.required' => 'Jam reservasi wajib dipilih.',
            'reservation_time.date_format' => 'Format jam tidak valid.',
            'employee_id.exists' => 'Pegawai tidak valid.',
            'customer_name.required' => 'Nama wajib diisi.',
            'customer_name.max' => 'Nama maksimal 100 karakter.',
            'customer_phone.required' => 'Nomor telepon wajib diisi.',
            'customer_phone.regex' => 'Nomor telepon hanya boleh berisi angka, spasi, tanda + atau -, minimal 8 karakter.',
        ]);

        // Harga dan durasi diambil dari database, bukan dari kiriman browser
        $services = $this->findServices((int) $data['branch_id'], $data['services']);

        if (! $services) {
            return back()->withInput()->withErrors([
                'services' => 'Layanan yang dipilih tidak valid untuk cabang ini.',
            ]);
        }

        $branch = Branch::findOrFail($data['branch_id']);
        $date = Carbon::parse($data['reservation_date']);
        $duration = (int) $services->sum('duration');

        $bookingCode = DB::transaction(function () use ($data, $services, $branch, $date, $duration) {
            // Kunci data pegawai cabang agar dua pelanggan tidak bisa
            // mengambil jam yang sama pada saat bersamaan
            Employee::where('branch_id', $branch->id_branches)->lockForUpdate()->get();

            $slots = $this->availableSlots($branch, $date, $duration);
            $candidates = $slots[$data['reservation_time']] ?? [];
            $candidateIds = array_map('intval', array_column($candidates, 'id'));

            if (empty($candidateIds)) {
                throw ValidationException::withMessages([
                    'reservation_time' => 'Jam yang dipilih sudah tidak tersedia. Silakan pilih jam lain.',
                ]);
            }

            if (! empty($data['employee_id'])) {
                if (! in_array((int) $data['employee_id'], $candidateIds, true)) {
                    throw ValidationException::withMessages([
                        'employee_id' => 'Pegawai yang dipilih tidak tersedia pada jam tersebut.',
                    ]);
                }
                $employeeId = (int) $data['employee_id'];
            } else {
                // Pelanggan tidak memilih pegawai: tugaskan yang paling sedikit reservasinya
                $employeeId = $this->pickLeastBusy($candidateIds, $date);
            }

            $reservation = Reservation::create([
                'branch_id' => $branch->id_branches,
                'employee_id' => $employeeId,
                'customer_name' => $data['customer_name'],
                'customer_phone' => $data['customer_phone'],
                'booking_code' => $this->generateBookingCode($date),
                'reservation_date' => $date->toDateString(),
                'reservation_time' => $data['reservation_time'],
                'total_price' => (int) $services->sum('price'),
                'status' => 'pending',
            ]);

            foreach ($services as $service) {
                $reservation->details()->create([
                    'service_id' => $service->id_services,
                    'service_price' => $service->price,
                    'duration' => $service->duration,
                ]);
            }

            return $reservation->booking_code;
        });

        return redirect()->route('reservation.show', $bookingCode);
    }

    // Halaman konfirmasi (bukti reservasi)
    public function show(string $bookingCode)
    {
        $reservation = Reservation::with(['branch', 'employee', 'details.service'])
            ->where('booking_code', $bookingCode)
            ->firstOrFail();

        return view('public.reservation-confirmation', compact('reservation'));
    }

    // Layanan yang dipilih harus ada, tersedia, dan milik cabang yang dipilih
    private function findServices(int $branchId, array $serviceIds)
    {
        $serviceIds = array_unique($serviceIds);

        $services = Service::where('branch_id', $branchId)
            ->where('status', 'available')
            ->whereIn('id_services', $serviceIds)
            ->get();

        return $services->count() === count($serviceIds) ? $services : null;
    }

    // Menghitung jam yang tersedia.
    // Hasil: ['09:00' => [['id' => 1, 'name' => 'Sari'], ...], '09:30' => [...]]
    private function availableSlots(Branch $branch, Carbon $date, int $duration): array
    {
        $dayOfWeek = $date->dayOfWeekIso; // 1 = Senin ... 7 = Minggu
        $branchOpen = $this->toMinutes($branch->open_time);
        $branchClose = $this->toMinutes($branch->close_time);

        // Pegawai cabang yang bekerja pada hari tersebut
        $employees = Employee::where('branch_id', $branch->id_branches)
            ->with(['schedules' => fn ($query) => $query->where('day_of_week', $dayOfWeek)])
            ->orderBy('id_employees')
            ->get()
            ->filter(fn ($employee) => $employee->schedules->isNotEmpty());

        // Reservasi aktif pegawai-pegawai tersebut pada tanggal itu
        $reservations = Reservation::with('details')
            ->whereDate('reservation_date', $date->toDateString())
            ->whereIn('employee_id', $employees->pluck('id_employees')->values()->all())
            ->where('status', '!=', 'cancelled')
            ->get()
            ->groupBy('employee_id');

        // Jika tanggalnya hari ini, jam yang sudah lewat tidak ditawarkan
        $nowMinutes = $date->isToday() ? (now()->hour * 60 + now()->minute) : -1;

        $slots = [];

        foreach ($employees as $employee) {
            $schedule = $employee->schedules->first();

            $start = max($branchOpen, $this->toMinutes($schedule->start_time));
            $end = min($branchClose, $this->toMinutes($schedule->end_time));

            // Rentang waktu yang sudah terpakai oleh pegawai ini: [mulai, selesai]
            $busy = ($reservations[$employee->id_employees] ?? collect())->map(function ($reservation) {
                $from = $this->toMinutes($reservation->reservation_time);

                return [$from, $from + (int) $reservation->details->sum('duration')];
            });

            for ($time = $start; $time + $duration <= $end; $time += self::SLOT_STEP) {
                if ($time <= $nowMinutes) {
                    continue;
                }

                // Bentrok jika rentang baru beririsan dengan rentang yang sudah ada
                $overlap = $busy->contains(
                    fn ($range) => $time < $range[1] && ($time + $duration) > $range[0]
                );

                if (! $overlap) {
                    $slots[$this->fromMinutes($time)][] = [
                        'id' => $employee->id_employees,
                        'name' => $employee->name,
                    ];
                }
            }
        }

        ksort($slots);

        return $slots;
    }

    // Pilih pegawai dengan reservasi paling sedikit pada tanggal tersebut
    private function pickLeastBusy(array $employeeIds, Carbon $date): int
    {
        $load = Reservation::whereDate('reservation_date', $date->toDateString())
            ->whereIn('employee_id', $employeeIds)
            ->where('status', '!=', 'cancelled')
            ->selectRaw('employee_id, COUNT(*) as total')
            ->groupBy('employee_id')
            ->pluck('total', 'employee_id');

        return (int) collect($employeeIds)->sortBy(fn ($id) => $load[$id] ?? 0)->first();
    }

    // Contoh hasil: ELR-20261201-AB3K9Z
    private function generateBookingCode(Carbon $date): string
    {
        do {
            $code = 'ELR-' . $date->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Reservation::where('booking_code', $code)->exists());

        return $code;
    }

    // '09:30:00' atau '09:30' menjadi 570 (menit sejak tengah malam)
    private function toMinutes(string $time): int
    {
        [$hour, $minute] = explode(':', $time);

        return ((int) $hour * 60) + (int) $minute;
    }

    // 570 menjadi '09:30'
    private function fromMinutes(int $minutes): string
    {
        return sprintf('%02d:%02d', intdiv($minutes, 60), $minutes % 60);
    }
}