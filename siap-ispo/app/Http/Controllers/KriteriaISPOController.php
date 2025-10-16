<?php

namespace App\Http\Controllers;

use App\Models\KriteriaISPO;
use Illuminate\Http\Request;

class KriteriaISPOController extends Controller
{
    public function index()
    {
        $kriteria = KriteriaISPO::all();
        return view('admin.kriteria.index', compact('kriteria'));
    }

    public function create()
    {
        return view('admin.kriteria.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kriteria' => 'required|string|max:100',
            'indikator' => 'required|string|max:100',
            'bobot' => 'required|numeric|min:0|max:100',
        ]);

        KriteriaISPO::create($request->all());

        return redirect()
            ->route('admin.kriteria.index')
            ->with('success', 'Kriteria ISPO berhasil ditambahkan!');
    }

    public function show(KriteriaISPO $kriterium)
    {
        return view('admin.kriteria.show', compact('kriterium'));
    }

    public function edit(KriteriaISPO $kriterium)
    {
        return view('admin.kriteria.edit', compact('kriterium'));
    }

    public function update(Request $request, KriteriaISPO $kriterium)
    {
        $request->validate([
            'nama_kriteria' => 'required|string|max:100',
            'indikator' => 'required|string|max:100',
            'bobot' => 'required|numeric|min:0|max:100',
        ]);

        $kriterium->update($request->all());

        return redirect()
            ->route('admin.kriteria.index')
            ->with('success', 'Kriteria ISPO berhasil diperbarui!');
    }

    public function destroy(KriteriaISPO $kriterium)
    {
        $kriterium->delete();

        return redirect()
            ->route('admin.kriteria.index')
            ->with('success', 'Kriteria ISPO berhasil dihapus.');
    }
}
