<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UnitBisnis;
use Illuminate\Support\Facades\Log;

class UnitBisnisController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $units = UnitBisnis::orderBy('nama_unit_bisnis', 'asc')->get();
        return view('admin.unit-bisnis.index', compact('units'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.unit-bisnis.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_unit_bisnis' => 'required|string|max:255|unique:unit_bisnis,nama_unit_bisnis',
        ]);

        $res = UnitBisnis::create($validated);
        if (! $res) {
            Log::info('UnitBisnis Gagal dieksekusi', ['data' => $validated]);
            return redirect()->route('unit-bisnis.index')->with('error', 'Gagal menambahkan unit bisnis');
        }

        return redirect()->route('unit-bisnis.index')->with('success', 'Unit bisnis berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $unit = UnitBisnis::with(['magang', 'absen'])->findOrFail($id);
        return view('admin.unit-bisnis.show', compact('unit'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $unit = UnitBisnis::findOrFail($id);
        return view('admin.unit-bisnis.edit', compact('unit'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $unit = UnitBisnis::findOrFail($id);

        $validated = $request->validate([
            'nama_unit_bisnis' => 'required|string|max:255|unique:unit_bisnis,nama_unit_bisnis,' . $id,
        ]);

        $unit->update($validated);

        return redirect()->route('unit-bisnis.index')->with('success', 'Unit bisnis berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $unit = UnitBisnis::findOrFail($id);

        if ($unit->magang()->exists()) {
            return redirect()->route('unit-bisnis.index')
                ->with('error', 'Unit bisnis "' . $unit->nama_unit_bisnis . '" tidak dapat dihapus karena masih memiliki data magang.');
        }

        $unit->delete();

        return redirect()->route('unit-bisnis.index')->with('success', 'Unit bisnis berhasil dihapus');
    }
}
