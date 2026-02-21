<?php

namespace App\Http\Controllers;

use App\Models\Mortality;
use App\Models\Batch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MortalityController extends Controller
{
    public function index()
    {
        $mortalities = Mortality::whereHas('batch.farm', function ($q) {
            $q->where('user_id', Auth::id());
        })->with('batch.farm')->orderBy('tanggal', 'desc')->get();

        return view('mortalities.index', compact('mortalities'));
    }

    public function create()
    {
        $batches = Batch::whereHas('farm', function ($q) {
            $q->where('user_id', Auth::id());
        })->where('status', 'aktif')->get();

        if ($batches->isEmpty()) {
            return redirect()->route('batches.create')->with('error', 'Silakan buat Batch aktif terlebih dahulu.');
        }

        return view('mortalities.create', compact('batches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'batch_id' => 'required|exists:batches,id',
            'tanggal' => 'required|date',
            'jumlah' => 'required|integer|min:1',
            'penyebab' => 'nullable|string',
        ]);

        $batch = Batch::findOrFail($validated['batch_id']);
        if ($batch->farm->user_id !== Auth::id())
            abort(403);

        Mortality::create($validated);

        return redirect()->route('mortalities.index')->with('success', 'Data kematian ayam berhasil disimpan.');
    }

    public function destroy(Mortality $mortality)
    {
        if ($mortality->batch->farm->user_id !== Auth::id())
            abort(403);
        $mortality->delete();
        return redirect()->route('mortalities.index')->with('success', 'Data kematian ayam berhasil dihapus.');
    }
}