<?php

namespace App\Http\Controllers;

use App\Models\Batch;
use App\Models\Farm;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BatchController extends Controller
{
    public function index()
    {
        $batches = Batch::whereHas('farm', function ($query) {
            $query->where('user_id', Auth::id());
        })->with('farm')->get();

        return view('batches.index', compact('batches'));
    }

    public function create()
    {
        $farms = Farm::where('user_id', Auth::id())->get();
        if ($farms->isEmpty()) {
            return redirect()->route('farms.create')->with('error', 'Silakan buat Peternakan terlebih dahulu sebelum menambahkan Batch.');
        }
        return view('batches.create', compact('farms'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'farm_id' => 'required|exists:farms,id',
            'nama_batch' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'jumlah_awal' => 'required|integer|min:1',
            'harga_beli_per_ekor' => 'required|numeric|min:0',
            'status' => 'required|in:aktif,panen,afkir',
        ]);

        // Pastikan farm_id milik user ini
        $farm = Farm::findOrFail($validated['farm_id']);
        if ($farm->user_id !== Auth::id())
            abort(403);

        Batch::create($validated);

        return redirect()->route('batches.index')->with('success', 'Batch berhasil ditambahkan.');
    }

    public function edit(Batch $batch)
    {
        if ($batch->farm->user_id !== Auth::id())
            abort(403);
        $farms = Farm::where('user_id', Auth::id())->get();
        return view('batches.edit', compact('batch', 'farms'));
    }

    public function update(Request $request, Batch $batch)
    {
        if ($batch->farm->user_id !== Auth::id())
            abort(403);

        $validated = $request->validate([
            'farm_id' => 'required|exists:farms,id',
            'nama_batch' => 'required|string|max:255',
            'tanggal_mulai' => 'required|date',
            'jumlah_awal' => 'required|integer|min:1',
            'harga_beli_per_ekor' => 'required|numeric|min:0',
            'status' => 'required|in:aktif,panen,afkir',
        ]);

        $farm = Farm::findOrFail($validated['farm_id']);
        if ($farm->user_id !== Auth::id())
            abort(403);

        $batch->update($validated);

        return redirect()->route('batches.index')->with('success', 'Batch berhasil diubah.');
    }

    public function destroy(Batch $batch)
    {
        if ($batch->farm->user_id !== Auth::id())
            abort(403);

        // Asumsi bisa dihapus. Tapi sebaiknya tambah cek jika ada data transaksi
        if ($batch->eggProductions()->exists() ||
        $batch->feedUsages()->exists() ||
        $batch->mortalities()->exists() ||
        $batch->healthRecords()->exists()) {
            return redirect()->route('batches.index')->with('error', 'Batch tidak dapat dihapus karena sudah memiliki data operasional.');
        }

        $batch->delete();
        return redirect()->route('batches.index')->with('success', 'Batch berhasil dihapus.');
    }
}