<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ServiceController extends Controller
{
    // Daftar layanan, bisa difilter per cabang (?branch=ID)
    public function index(Request $request)
    {
        $branches = Branch::orderBy('name')->get();

        $services = Service::with('branch')
            ->when($request->filled('branch'), fn ($query) => $query->where('branch_id', $request->branch))
            ->orderBy('branch_id')
            ->orderBy('name')
            ->get();

        return view('admin.services.index', compact('services', 'branches'));
    }

    // Form tambah
    public function create()
    {
        $branches = Branch::orderBy('name')->get();

        return view('admin.services.create', compact('branches'));
    }

    // Simpan data baru
    public function store(Request $request)
    {
        Service::create($this->validated($request));

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    // Form edit
    public function edit(Service $service)
    {
        $branches = Branch::orderBy('name')->get();

        return view('admin.services.edit', compact('service', 'branches'));
    }

    // Simpan perubahan
    public function update(Request $request, Service $service)
    {
        $data = $this->validated($request, $service);

        // Layanan yang sudah pernah dipesan tidak boleh dipindah cabang
        if ((int) $data['branch_id'] !== (int) $service->branch_id
            && $service->reservationDetails()->exists()) {
            return back()->withInput()->withErrors([
                'branch_id' => 'Cabang tidak dapat diubah karena layanan ini sudah pernah dipesan.',
            ]);
        }

        $service->update($data);

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    // Hapus layanan (ditolak jika sudah pernah dipesan)
    public function destroy(Service $service)
    {
        if ($service->reservationDetails()->exists()) {
            return redirect()->route('admin.services.index')
                ->with('error', 'Layanan tidak dapat dihapus karena sudah pernah dipesan. Ubah statusnya menjadi Tidak tersedia.');
        }

        $service->delete();

        return redirect()->route('admin.services.index')
            ->with('success', 'Layanan berhasil dihapus.');
    }

    // Validasi dipakai bersama oleh store dan update
    private function validated(Request $request, ?Service $service = null): array
    {
        return $request->validate([
            'branch_id' => ['required', 'exists:branches,id_branches'],
            'name' => [
                'required', 'string', 'max:100',
                // Nama layanan harus unik di dalam cabang yang sama
                Rule::unique('services', 'name')
                    ->where('branch_id', $request->branch_id)
                    ->ignore($service?->id_services, 'id_services'),
            ],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'integer', 'min:0'],
            'duration' => ['required', 'integer', 'min:1', 'max:1440'],
            'status' => ['required', Rule::in(['available', 'unavailable'])],
        ], [
            'branch_id.required' => 'Cabang wajib dipilih.',
            'branch_id.exists' => 'Cabang tidak valid.',
            'name.required' => 'Nama layanan wajib diisi.',
            'name.max' => 'Nama layanan maksimal 100 karakter.',
            'name.unique' => 'Layanan dengan nama ini sudah ada di cabang tersebut.',
            'description.max' => 'Deskripsi maksimal 500 karakter.',
            'price.required' => 'Harga wajib diisi.',
            'price.integer' => 'Harga harus berupa angka bulat.',
            'price.min' => 'Harga tidak boleh negatif.',
            'duration.required' => 'Durasi wajib diisi.',
            'duration.integer' => 'Durasi harus berupa angka bulat (menit).',
            'duration.min' => 'Durasi harus lebih dari 0 menit.',
            'duration.max' => 'Durasi maksimal 1440 menit.',
            'status.required' => 'Status wajib dipilih.',
            'status.in' => 'Status tidak valid.',
        ]);
    }
}