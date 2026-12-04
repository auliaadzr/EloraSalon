<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BranchController extends Controller
{
    // Daftar cabang
    public function index()
    {
        $branches = Branch::withCount(['employees', 'services'])
            ->orderBy('name')
            ->get();

        return view('admin.branches.index', compact('branches'));
    }

    // Form tambah
    public function create()
    {
        return view('admin.branches.create');
    }

    // Simpan data baru
    public function store(Request $request)
    {
        Branch::create($this->validated($request));

        return redirect()->route('admin.branches.index')
            ->with('success', 'Cabang berhasil ditambahkan.');
    }

    // Detail cabang
    public function show(Branch $branch)
    {
        $branch->load(['employees', 'services']);

        return view('admin.branches.show', compact('branch'));
    }

    // Form edit
    public function edit(Branch $branch)
    {
        return view('admin.branches.edit', compact('branch'));
    }

    // Simpan perubahan
    public function update(Request $request, Branch $branch)
    {
        $branch->update($this->validated($request, $branch));

        return redirect()->route('admin.branches.index')
            ->with('success', 'Cabang berhasil diperbarui.');
    }

    // Hapus cabang (ditolak jika masih dipakai data lain)
    public function destroy(Branch $branch)
    {
        if ($branch->employees()->exists()
            || $branch->services()->exists()
            || $branch->reservations()->exists()) {
            return redirect()->route('admin.branches.index')
                ->with('error', 'Cabang tidak dapat dihapus karena masih memiliki pegawai, layanan, atau reservasi.');
        }

        $branch->delete();

        return redirect()->route('admin.branches.index')
            ->with('success', 'Cabang berhasil dihapus.');
    }

    // Validasi dipakai bersama oleh store dan update
    private function validated(Request $request, ?Branch $branch = null): array
    {
        return $request->validate([
            'name' => [
                'required', 'string', 'max:100',
                Rule::unique('branches', 'name')->ignore($branch?->id_branches, 'id_branches'),
            ],
            'address' => ['required', 'string', 'max:255'],
            'open_time' => ['required', 'date_format:H:i'],
            'close_time' => ['required', 'date_format:H:i', 'after:open_time'],
        ], [
            'name.required' => 'Nama cabang wajib diisi.',
            'name.max' => 'Nama cabang maksimal 100 karakter.',
            'name.unique' => 'Nama cabang sudah digunakan.',
            'address.required' => 'Alamat wajib diisi.',
            'address.max' => 'Alamat maksimal 255 karakter.',
            'open_time.required' => 'Jam buka wajib diisi.',
            'open_time.date_format' => 'Format jam buka tidak valid.',
            'close_time.required' => 'Jam tutup wajib diisi.',
            'close_time.date_format' => 'Format jam tutup tidak valid.',
            'close_time.after' => 'Jam tutup harus setelah jam buka.',
        ]);
    }
}