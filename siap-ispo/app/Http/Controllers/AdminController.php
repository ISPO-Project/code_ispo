<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\PemetaanLahan;
use App\Models\DSS;
use App\Models\KriteriaISPO;
use App\Models\InformasiISPO;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalPekebun = User::where('role', 'pekebun')->count();
        $totalLahan = PemetaanLahan::count();
        $totalAnalisis = DSS::count();

        $latestPekebun = User::where('role', 'pekebun')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPekebun',
            'totalLahan',
            'totalAnalisis',
            'latestPekebun'
        ));
    }

    public function informasiIndex()
    {
        $informasi = InformasiISPO::all();
        return view('admin.informasi.index', compact('informasi'));
    }

    public function informasiCreate()
    {
        return view('admin.informasi.create');
    }

    public function informasiStore(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:100',
            'konten' => 'required|string',
        ]);

        InformasiISPO::create($request->all());

        return redirect()->route('admin.informasi.index')
            ->with('success', 'Informasi ISPO berhasil ditambahkan!');
    }

    public function informasiEdit($id)
    {
        $informasi = InformasiISPO::findOrFail($id);
        return view('admin.informasi.edit', compact('informasi'));
    }

    public function informasiUpdate(Request $request, $id)
    {
        $request->validate([
            'judul' => 'required|string|max:100',
            'konten' => 'required|string',
        ]);

        $informasi = InformasiISPO::findOrFail($id);
        $informasi->update($request->all());

        return redirect()->route('admin.informasi.index')
            ->with('success', 'Informasi ISPO berhasil diperbarui!');
    }

    public function informasiDestroy($id)
    {
        $informasi = InformasiISPO::findOrFail($id);
        $informasi->delete();

        return redirect()->route('admin.informasi.index')
            ->with('success', 'Informasi ISPO berhasil dihapus.');
    }
}
