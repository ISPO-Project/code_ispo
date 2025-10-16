<?php

namespace App\Http\Controllers;

use App\Models\InformasiISPO;
use Illuminate\Http\Request;

class InformasiISPOController extends Controller
{
    public function index()
    {
        $informasi = InformasiISPO::all();
        return view('admin.informasi.index', compact('informasi'));
    }

    public function create()
    {
        return view('admin.informasi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:100',
            'prinsip_ispo' => 'nullable|string|max:100',
            'konten' => 'required|string'
        ]);

        InformasiISPO::create($request->all());

        return redirect()->route('admin.informasi.index')
            ->with('success', 'Informasi berhasil ditambahkan!');
    }

    public function show(InformasiISPO $informasi)
    {
        return view('admin.informasi.show', compact('informasi'));
    }

    public function edit(InformasiISPO $informasi)
    {
        return view('admin.informasi.edit', compact('informasi'));
    }

    public function update(Request $request, InformasiISPO $informasi)
    {
        $request->validate([
            'judul' => 'required|string|max:100',
            'prinsip_ispo' => 'nullable|string|max:100',
            'konten' => 'required|string'
        ]);

        $informasi->update($request->all());

        return redirect()->route('admin.informasi.index')
            ->with('success', 'Informasi berhasil diperbarui!');
    }

    public function destroy(InformasiISPO $informasi)
    {
        $informasi->delete();

        return redirect()->route('admin.informasi.index')
            ->with('success', 'Informasi berhasil dihapus!');
    }
}
