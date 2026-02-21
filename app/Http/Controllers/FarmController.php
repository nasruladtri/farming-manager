<?php

namespace App\Http\Controllers;

use App\Models\Farm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FarmController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $farms = Farm::where('user_id', Auth::id())->get();
        return view('farms.index', compact('farms'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('farms.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_peternakan' => 'required|string|max:255',
            'lokasi' => 'nullable|string',
            'biaya_tetap_harian' => 'nullable|numeric|min:0',
        ]);

        $validated['user_id'] = Auth::id();
        Farm::create($validated);

        return redirect()->route('farms.index')->with('success', 'Peternakan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Farm $farm)
    {
        if ($farm->user_id !== Auth::id())
            abort(403);
        return view('farms.show', compact('farm'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Farm $farm)
    {
        if ($farm->user_id !== Auth::id())
            abort(403);
        return view('farms.edit', compact('farm'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Farm $farm)
    {
        if ($farm->user_id !== Auth::id())
            abort(403);

        $validated = $request->validate([
            'nama_peternakan' => 'required|string|max:255',
            'lokasi' => 'nullable|string',
            'biaya_tetap_harian' => 'nullable|numeric|min:0',
        ]);

        $farm->update($validated);

        return redirect()->route('farms.index')->with('success', 'Peternakan berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Farm $farm)
    {
        if ($farm->user_id !== Auth::id())
            abort(403);

        // Validation deletion rule: cannot delete if there are active batches
        if ($farm->batches()->where('status', 'aktif')->exists()) {
            return redirect()->route('farms.index')->with('error', 'Peternakan tidak dapat dihapus karena masih ada Batch yang aktif.');
        }

        $farm->delete();
        return redirect()->route('farms.index')->with('success', 'Peternakan berhasil dihapus.');
    }
}