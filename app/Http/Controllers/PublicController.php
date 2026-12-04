<?php

namespace App\Http\Controllers;

use App\Models\Branch;
use App\Models\Service;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    // Beranda
    public function home()
    {
        $branches = $this->branchesWithServiceCount();

        // 3 layanan termahal yang tersedia, nama yang sama di beberapa cabang ditampilkan sekali
        $featuredServices = Service::where('status', 'available')
            ->orderByDesc('price')
            ->get()
            ->unique('name')
            ->take(3);

        return view('public.home', compact('branches', 'featuredServices'));
    }

    // Informasi cabang
    public function branches()
    {
        $branches = $this->branchesWithServiceCount();

        return view('public.branches', compact('branches'));
    }

    // Informasi layanan per cabang, bisa difilter (?branch=ID)
    public function services(Request $request)
    {
        $branches = Branch::orderBy('name')->get();

        $listed = $request->filled('branch')
            ? $branches->where('id_branches', (int) $request->branch)
            : $branches;

        // Hanya layanan yang tersedia yang ditampilkan ke pelanggan
        $listed->load(['services' => fn ($query) => $query
            ->where('status', 'available')
            ->orderBy('name')]);

        return view('public.services', compact('branches', 'listed'));
    }

    // Daftar cabang beserta jumlah layanan yang tersedia
    private function branchesWithServiceCount()
    {
        return Branch::withCount([
            'services' => fn ($query) => $query->where('status', 'available'),
        ])->orderBy('name')->get();
    }
}