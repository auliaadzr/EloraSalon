<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Daftar akun pegawai
    public function index()
    {
        $users = User::where('role', 'employee')
            ->with('employee.branch')
            ->orderBy('name')
            ->get();

        $withoutAccount = Employee::whereNull('user_id')->count();

        return view('admin.users.index', compact('users', 'withoutAccount'));
    }

    // Form buat akun (hanya pegawai yang belum punya akun)
    public function create()
    {
        $employees = Employee::with('branch')
            ->whereNull('user_id')
            ->orderBy('name')
            ->get();

        if ($employees->isEmpty()) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Semua pegawai sudah memiliki akun. Tambahkan data pegawai terlebih dahulu.');
        }

        return view('admin.users.create', compact('employees'));
    }

    // Simpan akun baru dan hubungkan ke data pegawai
    public function store(Request $request)
    {
        $data = $request->validate([
            'employee_id' => [
                'required',
                Rule::exists('employees', 'id_employees')->whereNull('user_id'),
            ],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'password' => $this->passwordRules(true),
        ], $this->messages());

        $employee = Employee::findOrFail($data['employee_id']);

        DB::transaction(function () use ($data, $employee) {
            $user = User::create([
                'name' => $employee->name,
                'email' => $data['email'],
                'password' => $data['password'], // di-hash otomatis oleh model
                'role' => 'employee',
            ]);

            $employee->update(['user_id' => $user->id_users]);
        });

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun pegawai berhasil dibuat.');
    }

    // Form edit akun
    public function edit(User $user)
    {
        $this->ensureEmployeeAccount($user);

        $user->load('employee.branch');

        return view('admin.users.edit', compact('user'));
    }

    // Simpan perubahan akun
    public function update(Request $request, User $user)
    {
        $this->ensureEmployeeAccount($user);

        $data = $request->validate([
            'email' => [
                'required', 'email', 'max:100',
                Rule::unique('users', 'email')->ignore($user->id_users, 'id_users'),
            ],
            'password' => $this->passwordRules(false),
        ], $this->messages());

        $user->email = $data['email'];

        // Password hanya diganti jika diisi
        if (! empty($data['password'])) {
            $user->password = $data['password'];
        }

        // Nama akun mengikuti nama pegawai
        $user->name = $user->employee->name ?? $user->name;

        $user->save();

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun pegawai berhasil diperbarui.');
    }

    // Hapus akun (data pegawai tetap ada, kolom user_id otomatis menjadi kosong)
    public function destroy(User $user)
    {
        $this->ensureEmployeeAccount($user);

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Akun pegawai berhasil dihapus.');
    }

    // Halaman ini hanya boleh mengelola akun berole pegawai
    private function ensureEmployeeAccount(User $user): void
    {
        abort_if($user->role !== 'employee', 404);
    }

    // Aturan password: minimal 8 karakter, ada huruf dan angka, ada konfirmasi
    private function passwordRules(bool $required): array
    {
        return [
            $required ? 'required' : 'nullable',
            'string',
            'min:8',
            'confirmed',
            'regex:/^(?=.*[A-Za-z])(?=.*\d).+$/',
        ];
    }

    private function messages(): array
    {
        return [
            'employee_id.required' => 'Pegawai wajib dipilih.',
            'employee_id.exists' => 'Pegawai tidak valid atau sudah memiliki akun.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.max' => 'Email maksimal 100 karakter.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
            'password.regex' => 'Password harus mengandung huruf dan angka.',
        ];
    }
}