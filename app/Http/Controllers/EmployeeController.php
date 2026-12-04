<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Employee;
use Illuminate\Http\Request;

class EmployeeController extends Controller
{
    // Daftar pegawai, bisa difilter per cabang (?branch=ID)
    public function index(Request $request)
    {
        $branches = Branch::orderBy('name')->get();

        $employees = Employee::with(['branch', 'user'])
            ->when($request->filled('branch'), fn ($query) => $query->where('branch_id', $request->branch))
            ->orderBy('branch_id')
            ->orderBy('name')
            ->get();

        return view('admin.employees.index', compact('employees', 'branches'));
    }

    // Form tambah
    public function create()
    {
        $branches = Branch::orderBy('name')->get();

        return view('admin.employees.create', compact('branches'));
    }

    // Simpan data baru
    public function store(Request $request)
    {
        Employee::create($this->validated($request));

        return redirect()->route('admin.employees.index')
            ->with('success', 'Pegawai berhasil ditambahkan.');
    }

    // Detail pegawai
    public function show(Employee $employee)
    {
        $employee->load([
            'branch',
            'user',
            'schedules' => fn ($query) => $query->orderBy('day_of_week'),
        ]);

        $reservationCount = $employee->reservations()->count();

        return view('admin.employees.show', compact('employee', 'reservationCount'));
    }

    // Form edit
    public function edit(Employee $employee)
    {
        $branches = Branch::orderBy('name')->get();

        return view('admin.employees.edit', compact('employee', 'branches'));
    }

    // Simpan perubahan
    public function update(Request $request, Employee $employee)
    {
        $data = $this->validated($request);

        // Pegawai yang sudah punya reservasi tidak boleh dipindah cabang
        if ((int) $data['branch_id'] !== (int) $employee->branch_id
            && $employee->reservations()->exists()) {
            return back()->withInput()->withErrors([
                'branch_id' => 'Cabang tidak dapat diubah karena pegawai ini sudah memiliki reservasi.',
            ]);
        }

        $employee->update($data);

        return redirect()->route('admin.employees.index')
            ->with('success', 'Pegawai berhasil diperbarui.');
    }

    // Hapus pegawai (ditolak jika punya reservasi)
    public function destroy(Employee $employee)
    {
        if ($employee->reservations()->exists()) {
            return redirect()->route('admin.employees.index')
                ->with('error', 'Pegawai tidak dapat dihapus karena masih memiliki reservasi.');
        }

        // Jadwal kerja terhapus otomatis (cascade). Akun login ikut dihapus
        // agar tidak ada akun yang tidak terhubung ke data pegawai.
        $user = $employee->user;
        $employee->delete();
        $user?->delete();

        return redirect()->route('admin.employees.index')
            ->with('success', 'Pegawai berhasil dihapus.');
    }

    // Validasi dipakai bersama oleh store dan update
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'branch_id' => ['required', 'exists:branches,id_branches'],
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]{8,20}$/'],
            'request_fee' => ['nullable', 'integer', 'min:0'],
        ], [
            'branch_id.required' => 'Cabang wajib dipilih.',
            'branch_id.exists' => 'Cabang tidak valid.',
            'name.required' => 'Nama pegawai wajib diisi.',
            'name.max' => 'Nama pegawai maksimal 100 karakter.',
            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka, spasi, tanda + atau -, minimal 8 karakter.',
            'request_fee.integer' => 'Biaya request harus berupa angka bulat.',
            'request_fee.min' => 'Biaya request tidak boleh negatif.',
        ]);

        // Kolom dikosongkan berarti tidak ada biaya request
        $data['request_fee'] = $data['request_fee'] ?? 0;

        return $data;
    }
}