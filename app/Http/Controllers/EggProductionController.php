<?php

namespace App\Http\Controllers;

use App\Models\EggProduction;
use App\Models\Batch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EggProductionController extends Controller
{
    public function index()
    {
        $productions = EggProduction::whereHas('batch.farm', function ($q) {
            $q->where('user_id', Auth::id());
        })->with('batch.farm')->orderBy('tanggal', 'desc')->get();

        return view('egg-productions.index', compact('productions'));
    }

    public function create()
    {
        $batches = Batch::whereHas('farm', function ($q) {
            $q->where('user_id', Auth::id());
        })->where('status', 'aktif')->get();

        if ($batches->isEmpty()) {
            return redirect()->route('batches.create')->with('error', 'Silakan buat Batch aktif terlebih dahulu.');
        }

        return view('egg-productions.create', compact('batches'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'batch_id' => 'required|exists:batches,id',
            'tanggal' => 'required|date',
            'jumlah_telur' => 'required|integer|min:0',
            'telur_retak' => 'nullable|integer|min:0',
            'catatan' => 'nullable|string',
        ]);

        $batch = Batch::findOrFail($validated['batch_id']);
        if ($batch->farm->user_id !== Auth::id())
            abort(403);

        EggProduction::create($validated);

        return redirect()->route('egg-productions.index')->with('success', 'Data produksi telur berhasil disimpan.');
    }

    public function destroy(EggProduction $eggProduction)
    {
        if ($eggProduction->batch->farm->user_id !== Auth::id())
            abort(403);
        $eggProduction->delete();
        return redirect()->route('egg-productions.index')->with('success', 'Data produksi telur berhasil dihapus.');
    }
}